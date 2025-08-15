<?php

namespace App\Libraries\Couriers;

use App\Models\ApiList;
use App\Models\Order;
use App\Models\PickupAddress;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BlueDart
{
    public $base_url;

    protected $clientID;

    protected $clientSecret;

    protected $customerCode;

    protected $loginID;

    protected $licenceKey;

    protected $apiType;

    protected $originArea;

    protected $type;

    protected $shipment_type;

    protected $lable;

    protected $trackingApiKey;

    protected $productCode;

    protected $packType;

    function __construct($courier_id = false)
    {
        $api = ApiList::find($courier_id);

        $this->clientID = $api->credentails['client_id'] ?? '';

        $this->clientSecret = $api->credentails['client_secret'] ?? '';

        $this->customerCode = $api->credentails['customer_code'] ?? '';

        $this->loginID = $api->credentails['login_id'] ?? '';

        $this->licenceKey = $api->credentails['licence_key'] ?? '';

        $this->apiType = $api->credentails['api_type'] ?? '';

        $this->originArea = $api->credentails['origin_area'] ?? '';

        $this->type = $api->credentails['shipment_mode'] ?? '';

        $this->shipment_type = $api->credentails['type'] ?? '';
        $this->lable = $api->lable ?? '';

        $this->trackingLicenceKey = $api->credentails['tracking_licence_key'] ?? '';

        $this->productCode = $api->credentails['product_code'] ?? '';

        $this->packType = $api->credentails['pack_type'] ?? '';
    }

    public function token()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/token/v1/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'ClientID: ' . $this->clientID,
                'clientSecret: ' . $this->clientSecret
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $res = json_decode($response);

        $res = (object) $res;

        // Log::info('Token Generate Response', [$res]);

        if (!empty($res->status)) {
            return ['api' => $response, 'status' => false];
        }

        return ['status' => true, 'token' => $res->JWTToken ?? false];
    }

    public function shipOrder($order_id, $sub_api = '')
    {
        $token = $this->token();

        if ($this->type == 'apex' || $this->type == 'surface') {
            $payload = $this->ApexSurfacePayload($order_id, $this->type, $sub_api);
        } else {
            $payload = $this->payload($order_id, $this->type, $sub_api);
        }

        Log::info('BlueDart Api Request PROD - ' . $this->type, [$payload]);

        // pr($payload);

        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            // CURLOPT_URL => 'https://apigateway-sandbox.bluedart.com/in/transportation/waybill/v1/GenerateWayBill',
            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/waybill/v1/GenerateWayBill',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'JWTToken: ' . $token['token'],
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $response = json_decode($response, true);

        Log::info('BlueDart Api Response PROD', [$response]);

        if (!empty($response['status']) && $response['status'] == 400) {
            $message = !empty($response['error-response'][0]['Status']) ? $response['error-response'][0]['Status'] : array();

            $msgData = '';

            foreach ($message as $msg) {
                $msgData .= $msg['StatusInformation'] . ',' ?? '';
            }

            return [
                'courier' => !empty($this->shipment_type) && $this->shipment_type == 'b2c' ? $this->lable : 'bluedart_' . $this->type,
                'courier_status' => 'failed',
                'message' => $msgData,
                'api' => $response
            ];
        } else if (!empty($response['GenerateWayBillResult'])) {
            // pr($response['GenerateWayBillResult']);

            $data = (object) $response['GenerateWayBillResult'];

            $status = $data->Status ?? array();

            $message = '';

            foreach ($status as $st) {
                $st = (object) $st;

                $message .= !empty($st->StatusInformation) ? $st->StatusInformation . ',' : '';
            }

            return [
                'courier' => !empty($this->shipment_type) && $this->shipment_type == 'b2c' ? $this->lable : 'bluedart_' . $this->type,
                'courier_status' => 'success',
                'waybill' => $data->AWBNo ?? '',
                'api' => $response,
                'pickup_req_id' => $data->TokenNumber ?? 0,
                'message' => $message,
            ];
        } else {
            return [
                'courier' => !empty($this->shipment_type) && $this->shipment_type == 'b2c' ? $this->lable : 'bluedart_' . $this->type,
                'courier_status' => 'failed',
                'message' => 'Something went wrong in Api.',
                'api' => $response
            ];
        }
    }

    public function payload($id, $type_, $sub_api = '')
    {
        $b2b = Shipment::with(['Pickup', 'Rto'])->find($id);

        $delivery = $b2b->delivery;

        $del_address = $delivery['address'] ?? '';

        $dimensions = array();
        $pices = 0;

        if (!empty($b2b->dimensions)) {
            foreach ($b2b->dimensions as $dim) {
                $type = $b2b->dimensions[0]['type'];

                $length = $type == 'inch' ? ((int) $dim['length'] * 2.5) : $dim['length'];

                $height = $type == 'inch' ? ((int) $dim['height'] * 2.5) : $dim['height'];

                $width = $type == 'inch' ? ((int) $dim['width'] * 2.5) : $dim['width'];

                $counts = (int) $dim['box'];

                $dimensions[] = [
                    'Breadth' => (string) $width,
                    'Count' => (string) $counts,
                    'Height' => (string) $height,
                    'Length' => (string) $length,
                ];

                $pices += $counts;
            }
        }

        $PackType = '';

        if ($type_ == 'docx' && $sub_api == 'normal') {
            $PackType = '';
        } elseif ($type_ == 'docx' && $sub_api == 'tdd') {
            $pincodeService = $this->pincodeService($delivery['pincode'] ?? '');

            // $PackType = 'N';

            $PackType = $pincodeService ? 'T' : 'N';
        } elseif ($type_ == 'docx' && $sub_api == 'critical') {
            $PackType = 'C';
        }

        $pickupdate = strtotime('+10 hours') * 1000;

        $DeclaredValue = 0;

        if (!empty($b2b->invoices)) {
            foreach ($b2b->invoices as $invoice) {
                $DeclaredValue += (int) $invoice['invoice_amount'] ?? 0;
            }
        }

        $payload = [
            'Request' => [
                'Consignee' => [
                    'ConsigneeAddress1' => $del_address,
                    'ConsigneeAddress2' => $delivery['city'] ?? '',
                    'ConsigneeAddress3' => $delivery['state'] ?? '',
                    'ConsigneeAddressType' => '',
                    'ConsigneeAttention' => '',
                    'ConsigneeEmailID' => '',
                    'ConsigneeGSTNumber' => '',
                    'ConsigneeLatitude' => '',
                    'ConsigneeLongitude' => '',
                    'ConsigneeMaskedContactNumber' => '',
                    'ConsigneeMobile' => $delivery['phone'] ?? '',
                    'ConsigneeName' => $delivery['name'] ?? '',
                    'ConsigneePincode' => $delivery['pincode'] ?? '',
                    'ConsigneeTelephone' => $delivery['alternate_phone'] ?? ''
                ],
                'Returnadds' => [
                    'ManifestNumber' => '',
                    'ReturnAddress1' => !empty($b2b->Rto->address_1) ? $b2b->Rto->address_1 : ($b2b->Pickup->address_1 ?? ''),
                    'ReturnAddress2' => !empty($b2b->Rto->city) ? $b2b->Rto->city : ($b2b->Pickup->city ?? ''),
                    'ReturnAddress3' => !empty($b2b->Rto->state) ? $b2b->Rto->state : ($b2b->Pickup->state ?? ''),
                    'ReturnContact' => !empty($b2b->Rto->name) ? $b2b->Rto->name : ($b2b->Pickup->name ?? ''),
                    'ReturnEmailID' => !empty($b2b->Rto->email) ? $b2b->Rto->email : ($b2b->Pickup->email ?? ''),
                    'ReturnLatitude' => '',
                    'ReturnLongitude' => '',
                    'ReturnMaskedContactNumber' => '',
                    'ReturnMobile' => !empty($b2b->Rto->phone) ? $b2b->Rto->phone : ($b2b->Pickup->phone ?? ''),
                    'ReturnPincode' => !empty($b2b->Rto->pincode) ? $b2b->Rto->pincode : ($b2b->Pickup->pincode ?? ''),
                    'ReturnTelephone' => ''
                ],
                'Services' => [
                    'AWBNo' => '',
                    'ActualWeight' => $b2b->parcel_weight ?? 0,
                    'CollectableAmount' => 0,
                    'Commodity' => [],
                    'CreditReferenceNo' => $b2b->ref_no,
                    'DeclaredValue' => $DeclaredValue,
                    'Dimensions' => [],
                    'PDFOutputNotRequired' => true,
                    'PackType' => $PackType,
                    'PickupDate' => "/Date($pickupdate)/",
                    'PickupTime' => '1600',
                    'PieceCount' => $pices,
                    'ProductCode' => 'D',
                    'ProductType' => 0,
                    'RegisterPickup' => true,
                    'SpecialInstruction' => '',
                    'SubProductCode' => '',
                    'OTPBasedDelivery' => 0,
                    'OTPCode' => '',
                    'itemdtl' => [],
                    'noOfDCGiven' => 0,
                ],
                'Shipper' => [
                    'CustomerAddress1' => $b2b->Pickup->address_1 ?? '',
                    'CustomerAddress2' => $b2b->Pickup->city,
                    'CustomerAddress3' => $b2b->Pickup->state,
                    'CustomerCode' => $this->customerCode,  // env('BLUEDART_CUSTOMER_CODE'), //940111,
                    'CustomerEmailID' => '',
                    'CustomerGSTNumber' => '',
                    'CustomerLatitude' => '',
                    'CustomerLongitude' => '',
                    'CustomerMaskedContactNumber' => '',
                    'CustomerMobile' => $b2b->Pickup->phone ?? '',
                    'CustomerName' => $b2b->Pickup->name ?? '',
                    'CustomerPincode' => $b2b->Pickup->pincode ?? '',
                    'CustomerTelephone' => '',
                    'IsToPayCustomer' => false,
                    'OriginArea' => $this->originArea,  // env('BLUEDART_ORIGIN_AREA'), //"GGN",
                    'Sender' => $b2b->Pickup->name ?? '',
                    'VendorCode' => ''
                ]
            ],
            'Profile' => [
                'LoginID' => $this->loginID,  // env('BLUEDART_LOGIN_ID'),
                'LicenceKey' => $this->licenceKey,  // env('BLUEDART_LICENCE_KEY'),
                'Api_type' => $this->apiType,  // env('BLUEDART_API_TYPE')
            ]
            // "Profile" => [
            //     "LoginID" => "GG940111",
            //     "LicenceKey" => "kh7mnhqkmgegoksipxr0urmqesesseup",
            //     "Api_type" => "S"
            // ]
        ];

        // pr(($payload));

        return $payload;
    }

    public function ApexSurfacePayload($id, $api_type, $sub_api = '')
    {
        $b2b = Shipment::with(['Rto', 'Pickup'])->find($id);

        $delivery = $b2b->delivery;

        $del_address = $delivery['address'] ?? '';

        $dimensions = array();

        $pices = 0;

        if (!empty($b2b->dimensions)) {
            foreach ($b2b->dimensions as $dim) {
                $type = $b2b->dimensions[0]['type'];

                $length = $type == 'inch' ? ((int) $dim['length'] * 2.5) : $dim['length'];

                $height = $type == 'inch' ? ((int) $dim['height'] * 2.5) : $dim['height'];

                $width = $type == 'inch' ? ((int) $dim['width'] * 2.5) : $dim['width'];

                $counts = (int) $dim['box'] ?? 0;

                $dimensions[] = [
                    'Breadth' => (string) $width,
                    'Count' => (string) $counts,
                    'Height' => (string) $height,
                    'Length' => (string) $length,
                ];

                $pices += $counts;
            }
        }

        $PackType = '';

        if ($api_type == 'apex' && $sub_api == 'tdd') {
            $pincodeService = $this->pincodeService($delivery['pincode'] ?? '');

            $PackType = $pincodeService ? 'T' : 'N';
        }

        $product_code = $api_type == 'apex' ? 'A' : 'E';

        $sub_product_code = '';
        if ($this->shipment_type == 'b2c') {
            $product_code = $this->productCode;
            $PackType = $this->packType??'';
            $sub_product_code = !empty($b2b->cod_amount) ? 'C' : 'P';
        }

        $items = [];

        if (!empty($b2b->invoices)) {
            foreach ($b2b->invoices as $invoice) {
                $date = strtotime($invoice['invoice_date'] ?? 0) * 1000;

                $items[] = [
                    'CGSTAmount' => 0,
                    'HSCode' => '',
                    'IGSTAmount' => 0,
                    'IGSTRate' => 0,
                    'Instruction' => '',
                    'InvoiceDate' => "/Date($date)/",
                    'InvoiceNumber' => $invoice['invoice_no'] ?? '',
                    'ItemID' => '',
                    'ItemName' => $b2b->product_description ?? '',
                    'ItemValue' => $invoice['invoice_amount'] ?? 0,
                    'Itemquantity' => 1,
                    'PlaceofSupply' => '',
                    'ProductDesc1' => $b2b->product_description ?? '',
                    'ProductDesc2' => '',
                    'ReturnReason' => '',
                    'SGSTAmount' => 0,
                    'SKUNumber' => '',
                    'SellerGSTNNumber' => '',
                    'SellerName' => '',
                    'TaxableAmount' => 0,
                    'TotalValue' => $invoice['invoice_amount'] ?? 0,
                    'cessAmount' => '0.0',
                    'countryOfOrigin' => 'IN',
                    'docType' => 'INV',
                    'subSupplyType' => 1,
                    'supplyType' => '0'
                ];
            }
        }

        $pickupdate = strtotime('+10 hours') * 1000;

        $payload = [
            'Request' => [
                'Consignee' => [
                    'AvailableDays' => '',
                    'AvailableTiming' => '',
                    'ConsigneeAddress1' => $del_address,
                    'ConsigneeAddress2' => $delivery['city'] ?? '',
                    'ConsigneeAddress3' => $delivery['state'] ?? '',
                    'ConsigneeAddressType' => '',
                    'ConsigneeAttention' => '',
                    'ConsigneeEmailID' => '',
                    'ConsigneeGSTNumber' => '',
                    'ConsigneeLatitude' => '',
                    'ConsigneeLongitude' => '',
                    'ConsigneeMaskedContactNumber' => '',
                    'ConsigneeMobile' => $delivery['phone'] ?? '',
                    'ConsigneeName' => $delivery['name'] ?? '',
                    'ConsigneePincode' => $delivery['pincode'] ?? '',
                    'ConsigneeTelephone' => $delivery['alternate_pincode'] ?? ''
                ],
                'Returnadds' => [
                    'ManifestNumber' => '',
                    'ReturnAddress1' => !empty($b2b->Rto->address_1) ? $b2b->Rto->address_1 : ($b2b->Pickup->address_1 ?? ''),
                    'ReturnAddress2' => !empty($b2b->Rto->city) ? $b2b->Rto->city : ($b2b->Pickup->city ?? ''),
                    'ReturnAddress3' => !empty($b2b->Rto->state) ? $b2b->Rto->state : ($b2b->Pickup->state ?? ''),
                    'ReturnContact' => !empty($b2b->Rto->name) ? $b2b->Rto->name : ($b2b->Pickup->name ?? ''),
                    'ReturnEmailID' => !empty($b2b->Rto->email) ? $b2b->Rto->email : ($b2b->Pickup->email ?? ''),
                    'ReturnLatitude' => '',
                    'ReturnLongitude' => '',
                    'ReturnMaskedContactNumber' => '',
                    'ReturnMobile' => !empty($b2b->Rto->phone) ? $b2b->Rto->phone : ($b2b->Pickup->phone ?? ''),
                    'ReturnPincode' => !empty($b2b->Rto->pincode) ? $b2b->Rto->pincode : ($b2b->Pickup->pincode ?? ''),
                    'ReturnTelephone' => ''
                ],
                'Services' => [
                    'AWBNo' => '',
                    'ActualWeight' => $b2b->parcel_weight ?? 0,
                    'CollectableAmount' => 0,
                    'Commodity' => [],
                    'CreditReferenceNo' => is_int($b2b->ref_no) ? (int) $b2b->ref_no : rand(11111111, 9999999),
                    'DeclaredValue' => !empty($b2b->cod_amount) ? $b2b->cod_amount : $b2b->invoices[0]['invoice_amount'],
                    'Dimensions' => $dimensions,
                    'FavouringName' => '',
                    'ForwardAWBNo' => '',
                    'ForwardLogisticCompName' => '',
                    'InsurancePaidBy' => '',
                    'InvoiceNo' => '',
                    'IsChequeDD' => '',
                    'IsDedicatedDeliveryNetwork' => false,
                    'IsForcePickup' => true,
                    'IsPartialPickup' => false,
                    'IsReversePickup' => false,
                    'ItemCount' => 1,
                    'Officecutofftime' => '',
                    'PDFOutputNotRequired' => true,
                    'PackType' => $PackType,
                    'PickupDate' => "/Date($pickupdate)/",
                    'PickupTime' => '1600',
                    'PieceCount' => $pices ?? '1',
                    'ProductCode' => $product_code,
                    'ProductType' => 1,
                    'RegisterPickup' => true,
                    'ProductFeature' => '',
                    'SpecialInstruction' => '',
                    'SubProductCode' => $sub_product_code,
                    'OTPBasedDelivery' => 0,
                    'OTPCode' => '',
                    'itemdtl' => $items,
                    'noOfDCGiven' => 0,
                ],
                'Shipper' => [
                    'CustomerAddress1' => $b2b->Pickup->address_1 ?? '',
                    'CustomerAddress2' => $b2b->Pickup->city,
                    'CustomerAddress3' => $b2b->Pickup->state,
                    'CustomerCode' => $this->customerCode,  // env('BLUEDART_CUSTOMER_CODE'), //940111,
                    'CustomerEmailID' => '',
                    'CustomerGSTNumber' => '',
                    'CustomerLatitude' => '',
                    'CustomerLongitude' => '',
                    'CustomerMaskedContactNumber' => '',
                    'CustomerMobile' => $b2b->Pickup->phone ?? '',
                    'CustomerName' => $b2b->Pickup->name ?? '',
                    'CustomerPincode' => $b2b->Pickup->pincode ?? '',
                    'CustomerTelephone' => '',
                    'IsToPayCustomer' => true,
                    'OriginArea' => $this->originArea,  // env('BLUEDART_ORIGIN_AREA'), //"GGN",
                    'Sender' => $b2b->Pickup->name ?? '',
                    'VendorCode' => ''
                ]
            ],
            'Profile' => [
                'LoginID' => $this->loginID,  // env('BLUEDART_LOGIN_ID'),
                'LicenceKey' => $this->licenceKey,  // env('BLUEDART_LICENCE_KEY'),
                'Api_type' => $this->apiType,  // env('BLUEDART_API_TYPE')
            ]
            // "Profile" => [
            //     "LoginID" => "GG940111",
            //     "LicenceKey" => "kh7mnhqkmgegoksipxr0urmqesesseup",
            //     "Api_type" => "S"
            // ]
        ];

        // pr(($payload));

        return $payload;
    }

    public function track($awb)
    {
        $token = $this->token();

        if (empty($this->trackingLicenceKey)) {
            return [
                'status' => false,
                'message' => 'Tracking Licence Key is not set',
            ];
        }
        $curl = curl_init();
        $api = 'https://apigateway.bluedart.com/in/transportation/tracking/v1/shipment?handler=tnt&loginid=' . $this->loginID . '&numbers=' . $awb . '&format=xml&lickey=' . $this->trackingLicenceKey . '&scan=1&action=custawbquery&verno=1&awb=awb';

        curl_setopt_array($curl, [
            CURLOPT_URL => $api,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => [
                'JWTToken: ' . $token['token'],
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $xmlObject = simplexml_load_string($response, 'SimpleXMLElement', LIBXML_NOCDATA);
        $json = json_encode($xmlObject, JSON_PRETTY_PRINT);

        $array = json_decode($json, true);

        if (!empty($array['Shipment']['Status'])) {
            return [
                'status' => true,
                'status' => $array['Shipment']['Status'] ?? '',
                'message' => $array['Shipment']['Status'] ?? '',
                'exp_del_date' => '',
                'del_date' => '',
                'pod_url' => '',
                'api_res' => $array,
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Something went wrong from API Side',
            ];
        }
    }

    public function pickupRequest(
        $request,
    ) {
        $request = (object) $request;

        $token = $this->token();

        $payload = $this->prPayload($request, $this->type);

        Log::info('Pickup Request blueDart Payload', [$payload]);

        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/pickup/v1/RegisterPickup',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'JWTToken: ' . $token['token'],
                'content-type: application/json'
            ],
        ]);

        $response = curl_exec($curl);

        $err = curl_error($curl);

        curl_close($curl);

        $res = json_decode($response);

        Log::info('Pickup Request Blue Dart Response', [$res]);

        if (!empty($res->status) && $res->status != 200) {
            $msg = $res->{'error-response'}[0]->StatusInformation ?? '';

            return [
                'courier' => 'bluedart',
                'status' => 'failed',
                'message' => $msg ?? 'Someting went wrong from API Side',
                'api' => $res,
            ];
        } else if (empty($res->RegisterPickupResult->IsError)) {
            return [
                'courier' => 'bluedart',
                'status' => 'success',
                'message' => '',
                'pickup_id' => $res->RegisterPickupResult->TokenNumber ?? '',
                'api' => $res,
            ];
        } else {
            return [
                'courier' => 'bluedart',
                'status' => 'failed',
                'message' => 'Something went wrong in Api Side',
                'api' => $res,
            ];
        }
    }

    private function prPayload($request, $courier)
    {
        if (empty($request))
            return false;

        $pickup = PickupAddress::where('warehouse_location', $request->pickup_location)->orWhere('_id', $request->pickup_location)->first();

        $pickup_date = strtotime($request->pickup_date ?? 0) * 1000;

        $pickup_time = $request->pickup_time ?? 0;

        // list($hours, $minutes) = explode(':', $pickup_time);

        // $pickup_time = ($hours * 3600 + $minutes * 60);

        $product_code = $courier == 'apex' ? 'A' : ($courier == 'docx' ? 'E' : 'D');

        $pic = $request->expected_packages ?? 0;

        $payload = [
            'request' => [
                'AWBNo' => [''],
                'AreaCode' => 'DEL',
                'CISDDN' => false,
                'ContactPersonName' => $pickup->name ?? '',
                'CustomerAddress1' => $pickup->address_1 ?? '',
                'CustomerAddress2' => $pickup->city ?? '',
                'CustomerAddress3' => $pickup->state ?? '',
                'CustomerCode' => $this->customerCode,  // env('BLUEDART_CUSTOMER_CODE'),
                'CustomerName' => $pickup->name ?? '',
                'CustomerPincode' => $pickup->pincode ?? '',
                'CustomerTelephoneNumber' => '',
                'DoxNDox' => '',
                'EmailID' => '',
                'IsForcePickup' => false,
                'IsReversePickup' => false,
                'MobileTelNo' => '',
                'NumberofPieces' => $pic,
                'OfficeCloseTime' => '2200',
                'PackType' => '',
                'ProductCode' => $product_code,
                'ReferenceNo' => '',
                'Remarks' => '',
                'RouteCode' => '',
                'ShipmentPickupDate' => "/Date($pickup_date)/",
                'ShipmentPickupTime' => $pickup_time,
                // "SubProducts" => [
                // "E-Tailing"
                // ],
                'VolumeWeight' => $request->weight ?? 0,
                'WeightofShipment' => $request->weight ?? 0,
                'isToPayShipper' => false
            ],
            'profile' => [
                'LoginID' => $this->loginID,  // env('BLUEDART_LOGIN_ID'),
                'LicenceKey' => $this->licenceKey,  // env('BLUEDART_LICENCE_KEY'),
                'Api_type' => $this->apiType,  // env('BLUEDART_API_TYPE')
            ]
        ];

        return $payload;
    }

    public function pincodeService($pincode)
    {
        $token = $this->token();

        $payload = [
            'pinCode' => $pincode,
            'profile' => [
                'LoginID' => env('BLUEDART_LOGIN_ID'),
                'LicenceKey' => env('BLUEDART_LICENCE_KEY'),
                'Api_type' => env('BLUEDART_API_TYPE')
            ]
        ];

        $payload = json_encode($payload);

        // print_r($payload);die;

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/finder/v1/GetServicesforPincode',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'JWTToken: ' . $token['token'],
                'content-type: application/json'
            ],
        ]);

        $response = curl_exec($curl);

        $err = curl_error($curl);

        curl_close($curl);

        $response = json_decode($response);

        if (!empty($response->GetServicesforPincodeResult->DPTDD10Inbound)) {
            if (strtolower($response->GetServicesforPincodeResult->DPTDD10Inbound) == 'yes') {
                return true;
            }
        }

        return false;
    }
}

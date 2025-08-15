<?php



namespace App\Libraries\Couriers;



use App\Models\Shipment;

use App\Models\Order;

use App\Models\User;

use App\Models\PickupAddress;

use App\Models\ApiList;

use App\Services\Notifaction;

use Illuminate\Console\View\Components\Alert;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Log;



class EshipzBlueDart
{

    protected $email;

    protected $password;

    protected $baseUrl;

    protected $type;

    protected $vendor_id;

    protected $token;

    protected $courier;

    function __construct($courier_id = false)
    {

        $api = ApiList::find($courier_id);

        $this->email = '';

        $this->password = '';

        $this->baseUrl = 'https://app.eshipz.com/api/';

        $this->type = $api->credentails['shipment_mode'] ?? '';

        $this->vendor_id = $api->credentails['vendor_id'] ?? '';

        $this->courier = $api->name ?? '';

        $this->token = $api->credentails['token'] ?? '67974b235b4256f02d602923';

    }





    // public function token()

    // {

    //     $curl = curl_init();

    //     curl_setopt_array($curl, array(

    //         CURLOPT_URL => $this->baseUrl . 'v2/login',

    //         CURLOPT_RETURNTRANSFER => true,

    //         CURLOPT_ENCODING => '',

    //         CURLOPT_MAXREDIRS => 10,

    //         CURLOPT_TIMEOUT => 0,

    //         CURLOPT_FOLLOWLOCATION => true,

    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

    //         CURLOPT_CUSTOMREQUEST => 'GET',

    //         CURLOPT_HTTPHEADER => array(

    //             'email: ' . $this->email,

    //             'password: ' . $this->password

    //         ),

    //     ));



    //     $response = curl_exec($curl);



    //     curl_close($curl);



    //     $res = json_decode($response);

    //     $res = (object)$res;



    //     Log::info('EshipZBluedart Token Generate Response', [$res]);

    //     if (!empty($res->status)) {

    //         return ['api' => $response, 'status' => false];

    //     }



    //     return ['status' => true, 'token' => $res->JWTToken ?? false];

    // }





    private function buildCurlCommand($url, $headers, $payload)
    {

        $curl = 'curl -X POST';

        $curl .= ' "' . $url . '"';



        foreach ($headers as $header) {

            $curl .= ' -H "' . $header . '"';

        }



        $curl .= " -d '" . addslashes($payload) . "'";

        return $curl;

    }



    public function shipOrder($shipment_id)
    {

        $payload = $this->payload($shipment_id, $this->type);



        Log::info('EshipZBlueDart Api Request PROD - ' . $this->type, [$payload]);

        $payload = json_encode($payload);



        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->baseUrl . 'v1/create-shipments',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $payload,

            CURLOPT_HTTPHEADER => array(

                    'X-API-TOKEN: ' . $this->token,

                    'Content-Type: application/json'

                ),

        ));





        // $curlCommand = $this->buildCurlCommand(

        //     $this->baseUrl . 'v1/create-shipments',

        //     [

        //         'X-API-TOKEN: ' . $this->token,

        //         'Content-Type: application/json'

        //     ],

        //     $payload

        // );

        // Log::info('EshipZBlueDart CURL Command:', [json_decode($curlCommand)]);



        $response = curl_exec($curl);

        curl_close($curl);





        // $response = '{

        // "data":{"created_at":"2025-01-28T08:37:09.557183","customer_reference":"SYSTEST879822","description":"","entered_weight":{"unit":"","value":""},"files":{"label":{"file_type":"pdf","invoice":"","label_meta":{"awb":"81956489204","box_count":1,"contents":"https://eazyship.s3.ap-south-1.amazonaws.com:443/eshipz/EZ905164176/81956489204.pdf","dest_code":"DEL / MVH / MVH","master_label_count":1,"org_code":"DEL / JIA","url":"https://eazyship.s3.ap-south-1.amazonaws.com:443/eshipz/EZ905164176/81956489204.pdf"},"paper_size":"PAPER_4X6"}},"order_id":"EZ905164176","rate":{"booking_cut_off":null,"charge_weight":{"unit":"kg","value":4.6},"delivery_date":null,"detailed_charges":[],"error_message":null,"info_message":null,"pickup_deadline":null,"service_name":"","service_type":"","total_charge":{"amount":0,"currency":"INR"},"transit_time":null},"references":[],"service_type":"eTailPrePaidAir","ship_date":"","slug":"bluedart","status":"created","tracking_link":"","tracking_numbers":["81956489204"],"updated_at":"2025-01-28T08:37:09.557205","user_id":"67974b235b4256f02d602923"},

        // "meta":{"code":200,"details":[],"message":"OK"}

        // }';



        $response = (object) json_decode($response, true);

        Log::info('EshipZBlueDart Api Response PROD', [$response]);



        if (!empty($response->meta['status']) && strtolower($response->meta['status']) == 'error') {

            $message1 = $response->meta['details'][0] ?? '';

            $message2 = $response->meta['message'] ?? '';

            return [

                'courier' => $this->courier,

                'courier_status' => 'failed',

                'message' => $message1 . ',' . $message2,

                'api' => $response

            ];

        } else if (!empty($response->meta['code']) && $response->meta['code'] == 200 && !empty($response->data['order_id'])) {

            $data = $response->data;



            $awb = $data['files']['label']['label_meta']['awb'] ?? '';

            $url = $data['files']['label']['label_meta']['url'] ?? '';

            $tracking_no = $data['tracking_numbers'][0] ?? '';

            return [

                'courier' => $this->courier,

                'courier_status' => 'success',

                'waybill' => $awb ?? '',

                'api' => $response,

                'label_url' => $url,

                'tracking_no' => $tracking_no,

                'slug' => $data['slug'] ?? '',

                'order_id' => $data['order_id'] ?? '',

                'message' => $response->meta['message'] ?? '',

            ];

        } else {

            return [

                'courier' => $this->courier,

                'courier_status' => 'failed',

                'message' => 'Something went wrong in Api.',

                'api' => $response

            ];

        }

    }





    public function payload($id, $type_)
    {

        $shipment = Shipment::with(['Pickup', 'Rto', 'outlet'])->find($id);

        $delivery = $shipment->delivery;



        $dimensions = array();
        $counts = 0;
        $noQ =0;

        if (!empty($shipment->dimensions)) {

            foreach ($shipment->dimensions as $dim) {

                $type = $shipment->dimensions[0]['type'];



                $length = $type == 'inch' ? ((int) $dim['length'] * 2.5) : $dim['length'];

                $height = $type == 'inch' ? ((int) $dim['height'] * 2.5) : $dim['height'];

                $width = $type == 'inch' ? ((int) $dim['width'] * 2.5) : $dim['width'];

                $counts = (int) $dim['box']??0;

                $noQ +=$counts;
                $dimensions = [

                    "width" => (int) $width,

                    "height" => (int) $height,

                    "length" => (int) $length,

                    "unit" => $type

                ];

            }

        }

        $invoice_no = $shipment->invoices[0]['invoice_no'] ?? '';

        $invoice_amount = $shipment->invoices[0]['invoice_amount'] ?? 0;

        $invoice_date = date('d/m/Y', strtotime($shipment->invoices[0]['invoice_date']));



        $courier = 'BlueDart';

        //$shipment_mode = $type_ == 'air' ? (($shipment->payment_mode == 'cod') ? 'eTailCODAir' : 'eTailPrePaidAir') : (($shipment->payment_mode == 'cod') ? 'eTailCODGround' : 'eTailPrePaidGround');

        $shipment_mode = $type_ == 'air' ? (($shipment->payment_mode == 'cod') ? 'eTailCODAir' : 'eTailPrePaidAir') : (($shipment->payment_mode == 'cod') ? 'Dart_Plus_COD' : 'Dart_Plus_Prepaid');

        $outletName = $shipment->outlet->outlet_name ?? '';



        $isDocument = false;

        $payload = [

            "billing" => [

                "paid_by" => "shipper"

            ],

            "vendor_id" => $this->vendor_id,

            "description" => $courier,

            "slug" => strtolower($courier),

            "purpose" => "commercial",

            "order_source" => "api",

            "parcel_contents" => $shipment->product_description,

            "is_document" => $isDocument,

            "service_type" => $shipment_mode,

            "charged_weight" => [

                "unit" => "KG",

                "value" => $shipment->parcel_weight ?? 0

            ],

            "customer_reference" => $shipment->ref_no,

            "invoice_number" => $invoice_no,

            "invoice_date" => $invoice_date,

            "is_cod" => $shipment->payment_mode == 'cod' ? true : false,

            "collect_on_delivery" => [

                "amount" => $shipment->cod_amount ?? 0,

                "currency" => "INR"

            ],

            "shipment" => [

                "ship_from" => [

                    "contact_name" => $shipment->Pickup->name ?? '',

                    "company_name" => $outletName,

                    "street1" => $shipment->Pickup->address_1 ?? '',

                    "street2" => $shipment->Pickup->state ?? '',

                    "city" => $shipment->Pickup->city ?? '',

                    "state" => $shipment->Pickup->state ?? '',

                    "postal_code" => $shipment->Pickup->pincode ?? '',

                    "phone" => $shipment->Pickup->phone ?? '',

                    "email" => $shipment->Pickup->email ?? '',

                    "tax_id" => "",

                    "country" => "IN",

                    "type" => "business",

                    "lat" => "",

                    "lng" => "",

                    "what3words" => "",

                    "id" => ""

                ],

                "ship_to" => [

                    "contact_name" => $delivery['name'] ?? '',

                    "company_name" => "",

                    "street1" => $delivery['address'] ?? '',

                    "street2" => $delivery['landmarks'] ?? '',

                    "city" => $delivery['city'] ?? '',

                    "state" => $delivery['state'] ?? '',

                    "postal_code" => $delivery['pincode'],

                    "phone" => $delivery['phone'],

                    "country" => "IN",

                    "type" => "residential",

                    "lat" => "",

                    "lng" => "",

                    "what3words" => "",

                    "id" => ""

                ],

                "return_to" => [

                    "contact_name" => !empty($shipment->Rto->name) ? $shipment->Rto->name : ($shipment->Pickup->name ?? ''),

                    "company_name" => "",

                    "street1" => !empty($shipment->Rto->address_1) ? $shipment->Rto->address_1 : ($shipment->Pickup->address_1 ?? ''),

                    "street2" => !empty($shipment->Rto->city) ? $shipment->Rto->city : ($shipment->Pickup->city ?? ''),

                    "city" => !empty($shipment->Rto->city) ? $shipment->Rto->city : ($shipment->Pickup->city ?? ''),

                    "state" => !empty($shipment->Rto->state) ? $shipment->Rto->state : ($shipment->Pickup->state ?? ''),

                    "postal_code" => !empty($shipment->Rto->pincode) ? $shipment->Rto->pincode : ($shipment->Pickup->pincode ?? ''),

                    "phone" => !empty($shipment->Rto->phone) ? $shipment->Rto->phone : ($shipment->Pickup->phone ?? ''),

                    "email" => !empty($shipment->Rto->email) ? $shipment->Rto->email : ($shipment->Pickup->email ?? ''),

                    "tax_id" => "",

                    "country" => "IN",

                    "type" => "business",

                    "lat" => "",

                    "lng" => "",

                    "what3words" => "",

                    "id" => ""

                ],

                "is_reverse" => false,

                "is_to_pay" => false,

                "parcels" => [

                    [

                        "description" => $shipment->product_description ?? '',

                        "box_type" => "custom",

                        "quantity" => 1,//(int)$noQ,

                        "weight" => [

                            "value" => $shipment->parcel_weight ?? 0,

                            "unit" => "kg"

                        ],

                        "dimension" => $dimensions,

                        "items" => [

                            [

                                "description" => $shipment->product_description ?? '',

                                "origin_country" => "IN",

                                "sku" => "",

                                "hs_code" => "",

                                "variant" => "",

                                "quantity" => 1,

                                "price" => [

                                    "amount" => $invoice_amount,

                                    "currency" => "INR"

                                ],

                                "weight" => [

                                    "value" => $shipment->parcel_weight ?? 0,

                                    "unit" => "kg"

                                ]

                            ]

                        ]

                    ]

                ]

            ]

        ];

        return $payload;

    }







    public function track($tracking_no)
    {

        if (empty($tracking_no))

            return ['status' => false, 'message' => 'Tracking No not found.'];



        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->baseUrl . 'v2/trackings',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => '{"track_id":' . $tracking_no . '}',

            CURLOPT_HTTPHEADER => array(

                    'Content-Type: application/json',

                    'X-API-TOKEN: ' . $this->token

                ),

        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $res = json_decode($response);

        // Log::info('Bludart Eshiz track',[$res]);

        if (!empty($res)) {

            $result = !empty($res[0]) ? $res[0] : [];

            $checkpoint = $result->checkpoints[0] ?? [];

            return [

                'del_date' => $result->delivery_date ?? '',

                'exp_del_date' => $result->expected_delivery_date ?? '',

                'pod_url' => $result->pod_link ?? '',

                'status' => $checkpoint->subtag ?? '',

                'message' => $checkpoint->remark ?? ''

            ];

        } else {

            return [

                'status' => false,

                'message' => 'Not found any tracking details'

            ];

        }

    }



    private function schedulePickupRequest()
    {

        $curl = curl_init();



        $pickupdate = strtotime("+10 hours");



        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->baseUrl . 'pickup',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => '{

                    "vendor_id": "5828567225",

                    "pick_datetime": ' . date("Y-m-d\TH:i:s", $pickupdate) . ',

                    "order_id": [

                        "EZ37767"

                    ],

                    "slug": "bluedart"

                }',

            CURLOPT_HTTPHEADER => array(

                'Content-Type: application/json',

                'X-API-TOKEN: '

            ),

        ));



        $response = curl_exec($curl);

        curl_close($curl);

        echo $response;

    }





    // public function downloadPOD($awb)

    // {

    //     $curl = curl_init();



    //     curl_setopt_array($curl, array(

    //         CURLOPT_URL => $this->baseUrl . 'getPOD',

    //         CURLOPT_RETURNTRANSFER => true,

    //         CURLOPT_ENCODING => '',

    //         CURLOPT_MAXREDIRS => 10,

    //         CURLOPT_TIMEOUT => 0,

    //         CURLOPT_FOLLOWLOCATION => true,

    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

    //         CURLOPT_CUSTOMREQUEST => 'POST',

    //         CURLOPT_POSTFIELDS => '{

    //                 "awb": ' . $awb . '

    //             }',

    //         CURLOPT_HTTPHEADER => array(

    //             'Content-Type: application/json',

    //             'X-API-TOKEN: ' . $this->token

    //         ),

    //     ));



    //     $response = curl_exec($curl);

    //     curl_close($curl);

    //     $res = json_decode($response);

    //     if (!empty($res->meta) && $res->meta->status == 'success') {

    //     } else {

    //         return ['status' => false, 'msg' => 'Not found any response.'];

    //     }

    // }



}


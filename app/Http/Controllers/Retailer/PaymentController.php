    <?php

    namespace App\Http\Controllers\Retailer;

    use App\Http\Controllers\Controller;
    use App\Http\Validation\PasswordValidation;
    use App\Http\Validation\PinValidation;
    use App\Http\Validation\ProfileValidation;
    use App\Libraries\Payment\PayWebsiteDuniya;
    use App\Libraries\Payment\PhonePe;
    use Illuminate\Support\Facades\Log;
    use App\Models\Outlet;
    use App\Models\Topup;
    use App\Models\User;
    use App\Support\Email;
    use Dompdf\Dompdf;
    use Exception;
    use Illuminate\Support\Facades\View;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Http;
    use App\Libraries\Wallet;

    class PaymentController extends Controller
    {

        public function initializePayment() {}

        public function redirect(Request $request)
        {

            Log::info('PayWebsiteDuniya Redirect Api Response', $request->all());
            $payWebduniya = new PayWebsiteDuniya();
            $res = $payWebduniya->redirectResponse($request->encRes);
            if (!empty($res)) {
                // $topup = Topup::orderBy('created', 'DESC')->first();
                // pr($topup->toArray());
                $topup = Topup::where('payment_id', $res->response->txn_id ?? '')->where('payment_has_code', $res->response->id ?? '')->first();

                if (!empty($topup->captured)) {
                    Log::info("Payment Already Captured By Wehook Response, PayWebsiteDuniya Topup", [$res->response->txn_id]);
                    return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');
                }

                if (!empty($res->status)) {
                    $topup->status           = 'success';
                } else {
                    $topup->status           = 'rejected';
                }
                $topup->admin_comment     = $res->response->msg ?? '';
                $topup->payment_channel   = 'PayWebsiteDuniya';
                $topup->admin_action      = 1;
                $topup->txn_id            = $res->response->txn_id ?? "";
                $topup->payment_has_code  = $res->response->id ?? '';
                $topup->payment_status    = $res->response->payment_status ?? '';
                $topup->api_response      = $res->response ?? array();
                $topup->save();

                if ($topup->status == 'success' && empty($topup->captured)) {
                    $amount = $topup->amount ?? 0;
                    //add topup amount in retailer wallet
                    addTopupAmount($topup->retailer_id, $amount);
                    /*start passbook debit functionality*/
                    $para = [
                        'retailer_id' => $topup->retailer_id,
                        'amount'      => $topup->amount,
                        'date'        => $topup->payment_date,
                        'fees'        => 0,
                        'type'        => 'credit',
                        'mode'        => $topup->payment_mode,
                        'remark'      => 'Amount Credit by PayWebsiteDuniya Topup',
                    ];
                    transferHistory($para);

                    $paymentPayload = [
                        "amount" => $topup->amount,
                        "currency" => "INR",
                        "reference_id" => $topup->txn_id,
                        "description" => "Amount Credit by PayWebsiteDuniya Topup",
                        "metadata" => "",
                        "remarks" => [
                            "status" => 'PayWebsiteDuniya Topup',
                            "admin_comment" => 'Amount Credit by PayWebsiteDuniya Topup',
                            "payment_date" => time(),
                            "payment_mode" => 'PayWebsiteDuniya Topup',
                            "payment_channel" => 'PayWebsiteDuniya Topup',
                            'channel'=> 'PayWebsiteDuniya Topup',
                            "topup_id"=> $topup->_id,
                            "topup_payment_id"=> $topup->payment_id
                        ]
                    ];
                    $wallet = new Wallet();
                    $result = $wallet->creditAmount($paymentPayload,$topup->retailer_id);

                    $topup = Topup::find($topup->_id);
                    $topup->captured = 1;
                    $topup->save();

                    /*end passbook debit functionality*/
                    Log::info("Amount Successfully Credited to wallet by PayWebsiteDuniya Topup", [$amount]);
                    return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');
                } else {
                    Log::warning("Amount not Credited to wallet, Due to not got success response from PayWebsiteDuniya.");
                    return redirect()->to('retailer/topup-history')->with('error', 'Something went wrong trans id not found.');
                }
            }
        }

        public function callback(Request $request)
        {

            Log::info('PayWebsiteDuniya Webhook Api Response', [$request->all()]);
            if (empty($request->all())) {
                return response(['status' => false, 'msg' => 'Not get Any Webhook Respone.', [$request->all()]]);
            }

            $payWebduniya = new PayWebsiteDuniya();
            $res = $payWebduniya->webhookResponse($request->encRes);
            if (!empty($res)) {
                // $topup = Topup::orderBy('created', 'DESC')->first();
                // pr($topup->toArray());
                $topup = Topup::where('payment_id', $res->response->txn_id ?? '')->where('payment_has_code', $res->response->id ?? '')->first();

                if (!empty($topup->captured)) {
                    Log::info("Payment Already Captured By Api Response, PayWebsiteDuniya Topup", [$res->response->txn_id]);
                    return false;
                }

                if (!empty($res->status)) {
                    $topup->status           = 'success';
                } else {
                    $topup->status           = 'rejected';
                }
                $topup->admin_comment     = $res->response->msg ?? '';
                $topup->payment_channel   = 'PayWebsiteDuniya';
                $topup->admin_action      = 1;
                $topup->txn_id            = $res->response->txn_id ?? "";
                $topup->payment_has_code  = $res->response->id ?? '';
                $topup->payment_status    = $res->response->payment_status ?? '';
                // $topup->api_response      = $res->response ?? array();
                if ($topup->save()) {

                    if ($topup->status == 'success' && empty($topup->captured)) {
                        $amount = $topup->amount ?? 0;
                        //add topup amount in retailer wallet
                        addTopupAmount($topup->retailer_id, $amount);
                        /*start passbook debit functionality*/
                        $para = [
                            'retailer_id' => $topup->retailer_id,
                            'amount'      => $topup->amount,
                            'date'        => $topup->payment_date,
                            'fees'        => 0,
                            'type'        => 'credit',
                            'mode'        => $topup->payment_mode,
                            'remark'      => 'Amount Credit by PayWebsiteDuniya Topup',
                        ];
                        transferHistory($para);
                        /*end passbook debit functionality*/

                        $paymentPayload = [
                            "amount" => $topup->amount,
                            "currency" => "INR",
                            "reference_id" => $topup->txn_id,
                            "description" => "Amount Credit by PayWebsiteDuniya Topup",
                            "metadata" => "",
                            "remarks" => [
                                "status" => 'PayWebsiteDuniya Topup',
                                "admin_comment" => 'Amount Credit by PayWebsiteDuniya Topup',
                                "payment_date" => time(),
                                "payment_mode" => 'PayWebsiteDuniya Topup',
                                "payment_channel" => 'PayWebsiteDuniya Topup',
                                'channel'=> 'PayWebsiteDuniya Topup',
                                "topup_id"=> $topup->_id,
                                "topup_payment_id"=> $topup->payment_id
                            ]
                        ];

                        $wallet = new Wallet();
                        $result = $wallet->creditAmount($paymentPayload,$topup->retailer_id);

                        $topup = Topup::find($topup->_id);
                        $topup->captured = 1;
                        $topup->save();

                        Log::info("Amount Successfully Credited to wallet by PayWebsiteDuniya Topup Webhook.", [$amount]);
                        // return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');
                    } else {
                        Log::warning("Amount not Credited to wallet, Due to some issue on Webhook Response.");
                        // return redirect()->to('retailer/topup-history')->with('error', 'Something went wrong trans id not found.');
                    }

                    return response(['status' => true, 'msg' => 'Webhook Response Captured Successfully.']);
                } else {
                    return response(['status' => false, 'msg' => 'Webhook Respone Not Captured Successfully.']);
                }
            } else {
                return response(['status' => false, 'msg' => 'Webhook Respone Not Captured Successfully.']);
            }
        }
    }

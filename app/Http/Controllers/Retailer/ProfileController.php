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



class ProfileController extends Controller

{

    public function index()

    {

        try {

            $data['outlet'] = Outlet::find(Auth::user()->outlet_id);

            return view('retailer.profile', $data);

        } catch (Exception $e) {

            print_r($e->getMessage());

        }

    }





    public function sendLink(Request $request)

    {

        $validatedData = $request->validate([

            'email'  => 'required|email|exists:users,email'

        ]);



        if ($request->email != Auth::user()->email)

            return response(['status' => 'error', 'msg' => 'Allow Only Registered Email ID!']);



        $token =  uniqid(18) . uniqid(18);

        $email = $request->email;



        $user = User::where('email', $email)->first();

        $user->token = $token;

        $user->save();



        $msg = '<td>

         <h5 class="text-center">Forgot Password link here.</h3

          <p>Click Here&nbsp;&nbsp;<a href="' . url('/retailer/forgot-pin/' . $token) . '">' . $token . '</a> to Change Your Pin</p>

            <table cellpadding="0" cellspacing="0">

            <tbody>

            <tr>

            <td class="text-center">

            <!-- <a href="#" class="btn btn-primary" target="_blank">Click here</a> -->

            <!-- <span style="font-size: 16px; font-weight:500;"> to complete the verification</span> -->

            </td>

            </tr>

            </tbody>

            </table>

        </td>';

        $message = $this->emailTemplate($msg);

        $subject = 'Forgot Pin Link';

        $dataM = ['msg' => $message, 'subject' => $subject, 'email' => $email];

        $email = new Email();

        $res = $email->composeEmail($dataM);



        if ($res) {

            return response(['status' => 'success', 'msg' => 'Please check your Email for reset pin.']);

        } else {

            $url = 'http://164.52.195.161/API/SendMsg.aspx?uname=20191682&pass=Cool@2020&send=WEBDUN&dest=' . $user->mobile_number . '&msg=Click Here&nbsp;&nbsp;<a href="' . url('forgot-password/' . $token) . '">' . $token . '</a> to Change Your Password';

            $ressponse = Http::get($url);

            if ($ressponse) {

                return response(['status' => 'success', 'msg' => 'Please check your SMS for reset pin.']);

            } else {

                return response(['status' => 'error', 'msg' => 'Someting Went Wrong.']);

            }

            return response(['status' => 'error', 'msg' => 'Someting Went Wrong.']);

        }

    }





    public function forgotPin($token)

    {

        $data['token'] = $token;

        return view('retailer.setting.forgot_pin', $data);

    }



    public function forgotPinSave(Request $request)

    {

        $validatedData = $request->validate([

            'confirm_pin'  => 'required|digits:4',

            'pin'  => 'required|digits:4|same:confirm_pin'

        ]);

        $pin = $request->pin;

        $token = $request->token;



        $user = User::where('token', $token)->first();

        $user->pin = $pin;

        if ($user->save())

            return redirect('/retailer/dashboard')->with('message', '<span class="text-success">Pin Reset Successfully, Please Login Here.</span>');



        return redirect()->back()->with('message', '<span class="text-danger">Pin not Reset, Please Try Again.</span>');

    }





    public function update(ProfileValidation $request, $id)

    {



        try {

            $outlet = Outlet::find($id);

            $outlet->retailer_name = $request->retailer_name;

            $outlet->mobile_no  = $request->mobile_no;

            $outlet->alternate_number = $request->alternate_number;

            $outlet->email    = $request->email;

            $outlet->gender = $request->gender;



            //for user photo

            if (!empty($request->file('profile_image')))

                $outlet->profile_image  = singleFile($request->file('profile_image'), 'attachment');



            if (!$outlet->save())

                return response(['status' => 'error', 'msg' => 'Profile not Updated!']);



            return response(['status' => 'success', 'msg' => 'Profile Updated Successfully!']);

        } catch (Exception $e) {



            print_r($e->getMessage());

        }

    }





    public function bankDetails(Request $request)

    {

        try {

            $outlet = Outlet::find($request->outlet_id);

            $outlet->bank_details = $request->bank_details;

            if (!$outlet->save())

                return response(['status' => 'error', 'msg' => 'Bank Details not Updated!']);



            return response(['status' => 'success', 'msg' => 'Bank Details Updated Successfully!']);

        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);

        }

    }



    // private function updateUser($request)

    // {

    //     $user = User::find(Auth::user()->_id);



    //     if (!Hash::check($request->old_password, $user->password))

    //         return false;



    //     $user->password = Hash::make($request->new_password);



    //     if ($user->save())

    //         return true;



    //     return false;

    // }





    public function pinPassword()

    {

        return view('retailer.setting.pin_password');

    }





    public function changePassword(PasswordValidation $request)

    {



        if (!empty($request->old_password)) {

            $user = User::find(Auth::user()->_id);



            if (!Hash::check($request->old_password, $user->password))

                return response(json_encode(array('validation' => ['old_password' => 'Password does not match current password'])));



            $user->password = Hash::make($request->new_password);



            if ($user->save())

                return response(['status' => 'success', 'msg' => 'Password Changed Successfully!']);



            return response(['status' => 'error', 'msg' => 'Password not Changed!']);

        }

    }





    public function changePin(PinValidation $request)

    {



        if (!empty($request->old_pin)) {

            $user = User::find(Auth::user()->_id);



            if (!$request->old_pin == $user->pin)

                return response(json_encode(array('validation' => ['old_pin' => 'Pin does not match current pin'])));



            $user->pin = $request->new_pin;



            if ($user->save())

                return response(['status' => 'success', 'msg' => 'Pin Changed Successfully!']);



            return response(['status' => 'error', 'msg' => 'Pin not Changed!']);

        }

    }



    public function profileCertificate($id)

    {

        $data['outlet'] = Outlet::with(['Apies'])->where('_id', $id)->first();

        //  pr($data);

        $dompdf = new Dompdf();

        $dompdf->loadHtml(View::make('retailer.profile_certificate', $data)->render());

        $dompdf->setPaper('A4');

        $dompdf->render();



        $dompdf->stream();

        return $dompdf->stream();

    }



    public function walletRecharge(Request $request)
    {
        try {
            $payment_id = uniqCode(6) . rand(1111, 9999);
            if ($request->payment_mode == 'phonePe') {
                $payload = ['payment_id' => $payment_id, 'amount' => ($request->amount * 100), 'phone_no' => Auth::user()->mobile_no];
                $phonePe = new PhonePe();
                $response = $phonePe->payment($payload);
            } elseif ($request->payment_mode == 'payWebsiteDuniya') {
                $websiteDuniya = new PayWebsiteDuniya();
                $response = $websiteDuniya->payment($request->amount, Auth::user()->outlet_id);
            }

            $paymentStatus = false;
            if (!empty($response) && $response['status'] == 'success') {
                $url = $response['url'];
                $paymentStatus = true;
            } else {
                return response(['status' => false, 'paymentStatus' => $paymentStatus, 'msg' => $response['api']->message ?? '']);
            }

            $topup = new Topup();
            $topup->retailer_id            = Auth::user()->_id;
            $topup->outlet_id              = Auth::user()->outlet_id;
            if (!empty(Auth::user()->franchisee_id))
                $topup->franchisee_id      = Auth::user()->franchisee_id;
            $topup->payment_id             = $response['trans_id'] ?? $payment_id;
            $topup->payment_has_code       = $response['has_code'] ?? '';
            $topup->payment_mode           = $request->payment_mode;
            $topup->payment_reference_id   =  '';
            $topup->amount                 = $request->amount;
            $topup->comment                = $response['message'] ?? '';
            $topup->message                = $response['message'] ?? '';
            $topup->attachment             = $response['url'] ?? '';
            $topup->api_response           = $response['api'] ?? array();
            $topup->payment_status         = $response['payment_status'] ?? 'failed';
            $topup->phone_no               = Auth::user()->mobile_no;
            $topup->status                 = 'pending';
            $topup->payment_date           = time();
            if ($topup->save())
                return response(['status' => true, 'url' => $url ?? '', 'paymentStatus' => $paymentStatus, 'msg' => 'Payment Initiated.']);

            return response(['status' => false, 'msg' => 'Transaction not saved!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }

    }


    public function phonePeRedirect(Request $request)
    {
        Log::info('PhonePe Redirect Response', [$request->all()]);
        $payload = [
            'merchantId' => $request->merchantId,
            'transactionId' => $request->transactionId
        ];
        $topup = Topup::where('payment_id', $request->transactionId)->first();
        if (empty($topup)) {
            return redirect()->to('retailer/passbook')->with('error', 'Something went wrong trans id not found.');
        }
        return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');

    }



    public function phonePeCallback(Request $request)
    {
        $response = $request->response;
        $res = base64_decode($response);
        $res = json_decode($res);
        Log::info('PhonePe Callback Response', [$res]);

        $trans_id = $res->data->merchantTransactionId ?? 0;
        $topup = Topup::where('payment_id', $trans_id)->first();
        if (empty($topup)) {
            Log::warning("Something went wrong trans id not found.");
            return false;
        }
        if($topup->status == 'success') {
            Log::info("PhonePe Topup already processed successfully.", [$trans_id]);
            return true;
        }
        if (!empty($res) && !empty($res->success) && $res->code == 'PAYMENT_SUCCESS') {
            // if (!empty($res) && $res['code'] == 'PAYMENT_SUCCESS') {
            $topup->status     = 'success';
            $topup->admin_comment  = $res->message ?? '';
            $topup->payment_channel = 'PhonePe';
            $topup->admin_action = 1;
            // $topup->callback_response = $res;
            $topup->txn_id            = $trans_id;
            $topup->payment_status    = $res->code ?? '';
            $topup->payment_msg       = $res->message ?? '';
            $topup->api_response      = $res ?? array();
            $topup->save();

            if ($topup->status == 'success') {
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
                    'remark'      => 'Amount Credit by PhonePe Topup - txn_id: ' . $trans_id,
                ];
                transferHistory($para);
                /*end passbook debit functionality*/

                $paymentPayload = [
                        "amount" => $topup->amount,
                        "currency" => "INR",
                        "reference_id" => $trans_id,
                        "description" => "Amount Credit by PhonePe Topup",
                        "metadata" => "",
                        "remarks" => [
                          "status" => $topup->status,
                          "payment_status" => $topup->payment_status,
                          "payment_msg" => $topup->payment_msg,
                          "payment_id" => $topup->payment_id,
                          'channel'=>'PhonePe',
                          "topup_id"=> $topup->_id
                        ]
                ];
                $wallet = new Wallet();
                $wallet->creditAmount($paymentPayload,Auth::user()->_id);
               
                Log::info("Amount Successfully Credited to wallet by PhonePe Topup", [$amount]);
            }
        } else {
            Log::warning("Amount not Credited to wallet, Due to not got success response from PhonePe.");
        }
        return true;
    }
}


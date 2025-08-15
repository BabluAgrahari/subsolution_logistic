<?php 
namespace App\Libraries\Wallet;

use App\Services\HMACAuth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class Wallet
{
    protected $hmacAuth;
    protected $baseUrl;
    protected $clientCode;

    public function __construct()
    {
        $this->hmacAuth = new HMACAuth();
        $this->baseUrl = env('WALLET_BASE_URL','https://wapi.websiteduniya.com');
        $this->clientCode = env('WALLET_CLIENT_CODE','SAYAN');
    }


    //for create user
    public function createUser($userId){
        $body = json_encode([
            'clientCode' => $this->clientCode,
            'userId' => $userId
        ]);
        $headers = $this->hmacAuth->generateAuthHeaders('POST', '/api/v1/users', $body);
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->post($this->baseUrl.'/api/v1/users', json_decode($body, true));
           Log::info("User Wallet user response",[$response->json()]);

           if(!empty($response->json()['success'])){
            $data = $response->json()['data']??[];
            return ['status'=>true,'data'=>$data];
           }else{
            return ['status'=>false,'message'=>$response->json()['message']??'Something went wrong'];
           }
       
    }

    //for credit amount in wallet
    public function creditAmount($payload,$retailerId){

        //check wallet user id is exist or not
        $user = User::where('_id',$retailerId)->with('outlet')->first();
        if(!empty($user) && empty($user->wallet_user_id)){
            $result = $this->createUser($user->_id);
            $user->wallet_user_id = $result['data']['userId']??'';
            $user->save();
        }
        $userId = $user->wallet_user_id;

        Log::info("User Wallet topup payload",[$payload]);
        //create topup
        $body = json_encode($payload);
        $headers = $this->hmacAuth->generateAuthHeaders('POST', '/api/v1/wallets/client/'.$this->clientCode.'/user/'.$userId.'/topup', $body);
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->post($this->baseUrl.'/api/v1/wallets/client/'.$this->clientCode.'/user/'.$userId.'/topup', json_decode($body, true));

        Log::info("User Wallet topup response",[$response->json()]);
        //check topup is success or not
        if(!empty($response->json()['success'])){
            return ['status'=>true,'txn_id'=>$response->json()['transaction_id']??''];
        }else{
            return ['status'=>false,'message'=>$response->json()['message']??'Something went wrong'];
        }
    }


    public function debitAmount($payload,$retailerId){

        $user = User::where('_id',$retailerId)->with('outlet')->first();
        $userId = $user->wallet_user_id;

        Log::info("User Wallet debit payload",[$payload]);
        $body = json_encode($payload);
        $headers = $this->hmacAuth->generateAuthHeaders('POST', '/api/v1/wallets/client/'.$this->clientCode.'/user/'.$userId.'/debit', $body);
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->post($this->baseUrl.'/api/v1/wallets/client/'.$this->clientCode.'/user/'.$userId.'/debit', json_decode($body, true));

        Log::info("User Wallet debit response",[$response->json()]);
   
        if(!empty($response->json()['success'])){
            return ['status'=>true,'txn_id'=>$response->json()['transaction_id']??''];
        }else{
            return ['status'=>false,'message'=>$response->json()['message']??'Something went wrong'];
        }
    }



    public function getWallet($user_id){
        $user = User::where('_id',$user_id)->with('outlet')->first();
        $userId = $user->wallet_user_id;

        $headers = $this->hmacAuth->generateAuthHeaders('GET', '/api/v1/users/'.$this->clientCode.'/'.$userId.'/wallet', '');
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->get($this->baseUrl.'/api/v1/users/'.$this->clientCode.'/'.$userId.'/wallet');

        Log::info("User Wallet get wallet response",[$response->json()]);
        if(!empty($response->json()['success'])){
            return ['status'=>true,'data'=>$response->json()['data']??[],'balance'=>$response->json()['data']['wallet']['balance']??0];
        }else{
            return ['status'=>false,'message'=>$response->json()['message']??'Something went wrong'];
        }

    }


    //for get transactions
    public function getTransactions($user_id,$page = 0,$size = 20){
        $user = User::where('_id',$user_id)->with('outlet')->first();
        $userId = $user->wallet_user_id;

        $headers = $this->hmacAuth->generateAuthHeaders('GET', '/api/v1/transactions/users/'.$userId.'?page='.$page.'&size='.$size, '');
        $response = Http::withHeaders($headers)
            ->withoutVerifying()
            ->get($this->baseUrl.'/api/v1/transactions/users/'.$userId.'?page='.$page.'&size='.$size);

        if(!empty($response->json()['success'])){
            return ['status'=>true,'data'=>$response->json()['data']??[]];
        }else{
            return ['status'=>false,'message'=>$response->json()['message']??'Something went wrong'];
        }
    }
}
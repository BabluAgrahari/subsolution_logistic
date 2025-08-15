<?php
  
namespace App\Console\Commands;
  
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\B2BShipment;
use App\Models\PickupAddress;
use App\Libraries\Couriers\Delhivery;
use Illuminate\Support\Facades\Log;
  
class TrackDelhiveryShipment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'track_delhivery_shipment:cron';
  
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Track B2B delhivery Shipment';
  
    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }
  
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        info("Cron Job running at ". now());
            Log::info('Cronnnnn JObs', [array('cron' => 'Jobs')]);
  
        /*------------------------------------------
        --------------------------------------------
        Write Your Logic Here....
        I am getting users and create new users if not exist....
        --------------------------------------------
        --------------------------------------------*/
        
        $shipdata = B2BShipment::where('courier' , 'delhivery')->whereIn('courier_status' , ['success','processing'])->get();
        if(!empty($shipdata)){
            foreach($shipdata as $data){
                if($data->courier_status == 'processing'){
                   $jobdata = self::getJobidStatus($data->job_id);
                 if(isset($jobdata['status']) && isset($jobdata['status']['success']) && $jobdata['status']['success'] == 1 ){

                         $data->courier             = 'delhivery';
                        $data->courier_status      =     ($jobdata['status']['type'] == 'Complete') ? 'success' : $jobdata['type'];
                        $data->response = $jobdata;
                        $data->awb = $jobdata['status']['value']['doc_waybill'];
                        $data->lrn = $jobdata['status']['value']['lrnum'];
                        $data->awbm =  $jobdata['status']['value']['waybills'];
                        $data->master_waybill = $jobdata['status']['value']['master_waybill'];
                //$order[0]->lrnum = $request['value']['lrnum'];
               // self::ship_express($request);
                        $data->save();
                    }
                }else{
                    // $res_data = self::deliveryTrack($data->lrn);
                    // if(isset($res_data['lrnum'])){
                    //     $data->status = $res_data['status'];
                    //     $data->track_response = $res_data;
                    // }

                }
            }
        }
      
  
        return Command::SUCCESS;
    }
    private function getJobidStatus($jobid){
        $del = new Delhivery();
        $token = $del->token();
        if(!$token['status']){
            return false;
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://btob.api.delhivery.com/v3/manifest?job_id=' . $jobid,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $token['token']
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return json_decode($response,true);
      

    }
    private function deliveryTrack($lrno){
       // $update = B2BShipment::find($id);
        $delhivery = new Delhivery();
        $res = $delhivery->track_api($lrno);

        return $res;
       
    }
}
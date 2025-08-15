<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zone;
use App\Models\ZoneArea;
use Exception;
use Illuminate\Support\Facades\Auth;

class ZoneAreaController extends Controller
{
	public function index(Request $request)
	{
		$query = ZoneArea::query()->with(['zone']);

		if (!empty($request->city))

		{
				$query->where('city', 'LIKE', "%$request->city%");
		}

		if (!empty($request->area_name)){
			$query->where('area_name', 'LIKE', "%$request->area_name%");
		}

			

		if (!empty($request->state)){
			$query->where('state', 'LIKE', "%$request->state%");
		}

			
      
      
      if (!empty($request->city)){
      	$query->where('city', 'LIKE', "%$request->city%");
      }
 	if (!empty($request->pincode)){
      	$query->where('pincode', (int)$request->pincode);
      }
			

		$perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
		$data['zoneareas'] = $query->orderBy('created', 'DESC')->paginate($perPage);
      
       if (!empty($request['perPage']))

                unset($request['perPage']);

            $data['filter']  = $request->all();
		return view('admin.zonearea.index',$data);
	}
	public function create()
	{
		try {
			$data['zones'] = Zone::all();
			return view('admin.zonearea.create', $data);
		} catch (Exception $e) {
			echo "somethid";
			die;
		}
	}

	public function store(Request $request)
	{
		try {
			 if(ZoneArea::where(['zone_id' =>$request->zone_id, 'pincode' => $request->pincode ])->exists()){
			 		return response(['status' => 'error', 'msg' => 'Already added area in this zone']);
			 }
			$save = new ZoneArea();
			$save->zone_id				= $request->zone_id;
			$save->area_name			= $request->area_name;
			$save->state 				= $request->state;
			$save->city 				= $request->city;
			$save->pincode 				= (int)$request->pincode;
			$save->is_oda 				= (int)$request->is_oda;
			$save->hill_status 			= (int)$request->hill_status;

			if (!$save->save())
				return response(['status' => 'error', 'msg' => 'ZoneArea not Created!']);

			return response(['status' => 'success', 'msg' => 'ZoneArea Created Successfully!']);
		} catch (Exception $e) {
			return response(['status' => 'error', 'msg' => $e->getMessage()]);
		}
	}
	public function getPostalBrach(Request $request)
	{
		// pr($request->all());
		// die;
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://api.postalpincode.in/postoffice/'.$request->name,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		));
		$response = curl_exec($curl);
		$responsedata = json_decode($response,true);
		curl_close($curl);
		//echo json_encode(array(array('label' =>'Anjum', 'value' => 'Anjum')));
		//pr($responsedata[0]['PostOffice']);
		$res_data = array();
		if(isset($responsedata[0]['PostOffice'])){
			foreach($responsedata[0]['PostOffice'] as $PostOffice){
				$arr = array(
					'label' => $PostOffice['Name'].'/'.$PostOffice['District'].'/'.$PostOffice['State'].'/'.$PostOffice['Pincode'],
					'value' => $PostOffice['Name'],
					'dist'  => $PostOffice['District'],
					'state'  => $PostOffice['State'],
					'pincode'  => $PostOffice['Pincode']
				);
				array_push($res_data, $arr );
			}
			echo json_encode($res_data);
		}
		
	}
	public function getPostalBrachByPincode(Request $request){
		// pr($request->all());
		// die;
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://api.postalpincode.in/pincode/'.$request->pincode,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		));
		$response = curl_exec($curl);
		$responsedata = json_decode($response,true);
		curl_close($curl);
		//echo json_encode(array(array('label' =>'Anjum', 'value' => 'Anjum')));
		// pr($responsedata);
		// die;
		$res_data = array();
		if(isset($responsedata[0]['PostOffice'])){
			foreach($responsedata[0]['PostOffice'] as $PostOffice){
				$arr = array(
					'label' => $PostOffice['Name'].'/'.$PostOffice['District'].'/'.$PostOffice['State'].'/'.$PostOffice['Pincode'],
					'value' => $PostOffice['Pincode'],
					'dist'  => $PostOffice['District'],
					'state'  => $PostOffice['State'],
					'city'  => $PostOffice['Name']
				);
				array_push($res_data, $arr );
			}
			echo json_encode($res_data);
		}
		
	}

	public function edit($id)
	{
		// pr($id);die;
		try {
			$data['zonearea'] = ZoneArea::find($id);
			//  pr($data['zonearea']);die;
			$data['zones'] = Zone::all();
			return view('admin.zonearea.edit', $data);
		} catch (Exception $e) {
			echo "somethid";
			die;
		}
	}

	public function update(Request $request ,$id)
	{
		try {
			
			$save = ZoneArea::find($id);
			$save->zone_id				= $request->zone_id;
			$save->area_name			= $request->area_name;
			$save->state 				= $request->state;
			$save->city 				= $request->city;
			$save->pincode 				= (int)$request->pincode;
			$save->is_oda 				= (int)$request->is_oda;
			$save->hill_status 			= (int)$request->hill_status;
			if (!$save->save())
				return response(['status' => 'error', 'msg' => 'ZoneArea not Update!']);

			return response(['status' => 'success', 'msg' => 'ZoneArea Update Successfully!']);
		} catch (Exception $e) {
			return response(['status' => 'error', 'msg' => $e->getMessage()]);
		}
	}
}

<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zone;
use App\Imports\ZoneImport;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
class ZoneController extends Controller
{
	public function index()
	{
		$data['zones'] = Zone::all();
		return view('admin.zone.index',$data);
		//dd(Zone::all());
	}
	/**
	* create method of resource
	**/
	public function create()
	{
		return view('admin.zone.create');
	}
	
	public function store(Request $request)
	{
		try{
			$zone = new Zone();
			$zone->name = $request->name;
			$zone->status = (int)$request->status;
			 if (!$zone->save())
                return response(['status' => 'error', 'msg' => 'Zone not Created!']);

            return response(['status' => 'success', 'msg' => 'Zone Created Successfully!']);

		}catch(Exception $e){
			return response(['status' => 'error', 'msg' => $e->getMessage()]);
		}
	}
	public function edit($id)
	{
		$zone = Zone::find($id);
		$data['zone'] = $zone;
		return view('admin.zone.edit',$data);
	}
	public function update(Request $request, $id)
	{
		try{
			$zone =  Zone::find($id);
			$zone->name = $request->name;
			$zone->status = (int)$request->status;
			 if (!$zone->save())
                return response(['status' => 'error', 'msg' => 'Zone not Created!']);

            return response(['status' => 'success', 'msg' => 'Zone Updated Successfully!']);
		}catch(Exception $e){
			return response(['status' => 'error', 'msg' => $e->getMessage()]);
		}
	}


	public function importZone(Request $request)
    {
		
		try {
           Excel::import(new ZoneImport, $request->file('file'));

                $zone = new Zone();
                $zone->name   			   = $name;
                $zone->status              = $status;
				if($zone->save())
            
			return response(['status' => true, 'msg' => 'Zone Imported Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }
}
<?php

namespace App\Http\Controllers\Upload;

use App\Http\Controllers\Controller;
use App\Models\Upload\Upload;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Get temporary uploaded files.
     */
    public function TemporaryUploadedFiles($user_id=null, $upload_type=null)
    {
        $upload=Upload::where('from_user',$user_id)->where('upload_type',"$upload_type")->where('upload_status',2)->get();
        return $upload;

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Upload $upload)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Upload $upload)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Upload $upload)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function NewUpload($channel_id=null,$user_id=null,$to_user=null,$content_id=null,$file_name=null,$file_path=null,$url=null,$upload_type=null,$upload_sort=null,$status=null)
    {
        $file= Upload::create([ 
            'channel_id'=>$channel_id, 
            'from_user'=>$user_id, 
            'to_user'=>$to_user, 
            'content_id'=>$content_id,
            'file_name'=>$file_name,
            'file_path'=>$file_path,
            'url'=>$url,
            'upload_type'=>$upload_type,
            'upload_sort'=>$upload_sort, 
            'date'=> date('Y-m-d'),
            'time'=> time(),
            'status'=> $status,
        ]);

        return $file;
    }

}

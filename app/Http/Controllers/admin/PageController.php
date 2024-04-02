<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentType;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;


class PageController extends Controller
{
    public function index()
    {
        $viewsDirectory = resource_path('views');
        $filesWithParents = $this->getFilesWithParents($viewsDirectory);
        foreach ($filesWithParents as &$file) {
            $file = str_replace('.blade.php', '', $file);
            // dd($file);
        }
        return view('admin.pages.index',compact('filesWithParents'));
    }

    public function create()
    {
        // $document_type = DocumentType::all();
        // $document = Document::all();
        $viewsDirectory = resource_path('views');
        $filesWithParents = $this->getFilesWithParents($viewsDirectory);
        // dd($filesWithParents);
        $save_dat [] = "" ;
        foreach ($filesWithParents as $key => $file) {
            // echo $file . "\n";
        }

        // foreach($filesWithParents as $key => $arrays){

        //     if($key == 'root'){
        //         foreach($arrays as $iterator => $value){
        //             $document_name = explode('.', $value);
        //             $data = [
        //                 'name' => $document_name[0],
        //                 'url_key' => $document_name[0],
        //                 'status' => 1,
        //                 'sort_order' => 10,
        //                 'show_in_nav' => 1,
        //                 'can_be_cached' => 1,
        //                 'document_type_id' => 1,
        //                 'view_id' => 1,
        //                 'user_id' => Auth::user()->id,
        //                 'parent_id' => null,
        //                 'layout_id' => 1,
        //             ];
        //             $document = Document::create($data);
        //             $save_data[$iterator] = json_encode(['id' => $document->id, 'name' => $document->name]);
        //         }
        //         dd($save_data, 'here in save data');
        //         $json_encoded_data = json_encode($save_data);
        //         if(in_array('welcome', $save_data))
        //             dd($save_data , 'here in request');
        //     }
        //     if($key != 'root'){
        //         $values = explode('\\', $key);
        //         dd($key, $values, count($values) , 'here in');
        //     }

        //     if($key === "admin\\auth\\testing"){
        //         $admin = explode('\\', $key);
        //         dd($admin,  $arrays, $filesWithParents,'here in request', $filesWithParents);
        //     }
        // }
        // dd('here out', $filesWithParents);

        return view('admin.pages.create', compact('filesWithParents'));
    }

    public function store(Request $request){
        // dd($request->all());
        // $data = [
        //     'name' => $request['document-name'],
        //     'url_key' => $request['document-url_key'],
        //     'status' => 1,
        //     'sort_order' => 10,
        //     'show_in_nav' => 1,
        //     'can_be_cached' => 1,
        //     'document_type_id' => $request['document_type'],
        //     'view_id' => 1,
        //     'user_id' => Auth::user()->id,
        //     'parent_id' => $request['parent_id'],
        //     'layout_id' => 1,
        // ];


        $name=$request->name;
        $description=$request->description;
        $bladeFilePath = resource_path('views/' . str_replace('.', '/', $name) . '.blade.php');
        $content="@extends('admin.layout.app')\n\n@section('content')\n $description\n@endsection\n\n
        ";
        if (File::exists($bladeFilePath)) {
            return back()->with('message','File already exists.');
        }
        File::put($bladeFilePath,$content);
        return back()->with('message','File created Succesfully...!');

    }

    public function getFilesWithParents($directory)
    {
        $filesByParents = [];

        $allFiles = File::allFiles($directory);
        // dd($allFiles);

        foreach ($allFiles as $file) {
            $relativePath = $file->getRelativePath();
            $filename = $file->getFilename();

            $parentKey = $relativePath ?: 'root';
            if (!isset($filesByParents[$parentKey])) {
                $filesByParents[$parentKey] = [];
            }

            $filesByParents[$parentKey][] = $filename;
        }
        //  dd($filesByParents);
        return $filesByParents;
    }

}

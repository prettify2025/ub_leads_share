<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use App\Models\AdminLoginModel;
use App\Models\ProductUserModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function ManageProductList(Request $request)
    {
        if (Session::has('loginID')) {
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }

            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";          
            $query = ProductModel::query();
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($search != ""){
                $query->where('ProductName', 'LIKE', "%$search%")->orWhere('ProductNameURL', 'LIKE', "%$search%");
            }
            $Product = $query->Where("ProductID", ">", 0)->orderBy('ProductID', 'desc')->paginate($PageSize);
            return view('Product.ManageProductData', ['Product'=>$Product]);
        }
        else{
            return redirect('/login');
        }
    }

    public function FillData(Request $request)
    {
        if (Session::has('loginID')) { 
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            } 
            $id = $request['id'] ?? "";
            $User = AdminLoginModel::Where("loginID", ">", 1)->orderBy('FullName', 'Asc')->get();
            if($id  != "") {
                $Product = ProductModel::findOrFail($id);
                $ProductUser = ProductUserModel::where('ProductID', $id)->pluck('loginID')->toArray();
                return view('Product.AddUpdProductData', ['Product'=>$Product, 'User'=>$User, 'ProductUser'=>$ProductUser]);
            }
            else{                
                return view('Product.AddUpdProductData', ['User'=>$User]);
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewProduct(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'ProductName' => 'required'
        ]);
        $existingUser = ProductModel::where('ProductName', $request->input('ProductName'))->first();
        if ($existingUser) {
            return redirect('/add-upd-segment')->with('fail', 'Product already exists with same details.');
        }
        $ProductModel = new ProductModel();
        $ProductNameURL = Str::slug($request->input(key: 'ProductName')); // Clean URL format
        $ProductModel->ProductName = $request->input('ProductName');
        $ProductModel->ProductNameURL = $ProductNameURL;
        $ProductModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $ProductModel->PostedDate = date('Y-m-d H:i:s');
        $ProductModel->CreatedBy = Session::get('FullName');
        $ProductModel->CreatedOn = date('Y-m-d H:i:s');
        $ProductModel->save();
        $UserBox = $request->input('UserBox', []);
        foreach ($UserBox as $value) {
            $ProjectUser = new ProductUserModel();
            $ProjectUser->loginID = intval($value);
            $ProjectUser->ProductID = intval($ProductModel->ProductID);
            $ProjectUser->save();
        }
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Product',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a product as named - ' . $request->input('ProductName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-segments')->with('success', 'Product added successfully!');
    }

    public function UpdateProduct(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'ProductName' => 'required'
        ]);
        $existingUser = ProductModel::where('ProductID', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('ProductName', $request->input('ProductName'));
            })
            ->first();
        if ($existingUser) {
            return redirect('/add-upd-segment')->with('fail', 'Product already exists with same details.');
        }
        $ProductModel = ProductModel::find($id);
        if (!$ProductModel) {
            return back()->with('fail', 'Product not found.');
        }
        $ProductNameURL = Str::slug($request->input(key: 'ProductName')); // Clean URL format
        $ProductModel->ProductName = $request->input('ProductName');
        $ProductModel->ProductNameURL = $ProductNameURL;
        $ProductModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $ProductModel->UpdatedBy = Session::get('FullName');
        $ProductModel->UpdatedOn = date('Y-m-d H:i:s');
        $ProductModel->save();
        $ProductUserDelete = ProductUserModel::where('ProductID', $id);
        $ProductUserDelete->delete();
        $UserBox = $request->input('UserBox', []);
        foreach ($UserBox as $value) {
            $ProjectUser = new ProductUserModel();
            $ProjectUser->loginID = intval($value);
            $ProjectUser->ProductID = intval($ProductModel->ProductID);
            $ProjectUser->save();
        }
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update Product profile',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated a Project the name as - ' . $request->input('ProductName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-segments')->with('success', 'Product updated successfully!');
    }
}
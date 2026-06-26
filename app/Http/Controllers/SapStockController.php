<?php

namespace App\Http\Controllers;

use App\DataTables\SAPStockDataTable;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SapStock;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\PlannedSOP;
use App\Models\PlannedSopSaleData;
use App\Models\PrimarySales;
use App\Models\ProductDetails;
use Gate;

use App\Models\Customers;
use App\Models\DealerAppointment;
use App\Models\DealerAppointmentKyc;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Laravel\Passport\Token;
use Auth;
use DB;
use Illuminate\Support\Facades\Storage;

class SapStockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(SAPStockDataTable $dataTable, Request $request)
    {

        // $totalBytes = 0;

        // $files = Storage::disk('s3')->allFiles(); // entire bucket

        // foreach ($files as $file) {
        //     // count only image files
        //     if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $file)) {
        //         $totalBytes += Storage::disk('s3')->size($file);
        //     }
        // }

        // // Convert to GB
        // $totalSizeGB = round($totalBytes / 1024 / 1024 / 1024, 2);

        // dd($totalSizeGB . ' GB');
        // $path = 'Sep-2025.xlsx';

        // if (!file_exists($path)) {
        //     return 'File not found!';
        // }

        // Excel::import(new class implements ToCollection {
        //     public function collection(Collection $rows)
        //     {
        //         foreach ($rows as $index => $row) {
        //             if ($index > 1) {
        //                 // dd($row);
        //                 $qty = $row[7];
        //                 $branch_id = $row[11]; 
        //                 $product_id = $row[12]; 
        //                 $plans = PlannedSOP::where('branch_id', $branch_id)->where('product_id', $product_id)->where('planning_month', '2025-08-01')->first();
        //                 $order_id = $updatedString = str_replace('August', 'September', $plans->order_id);
        //                 // dd($qty, $branch_id, $product_id, $plans, $order_id);

        //                 $plans->order_id = $order_id;
        //                 $plans->planning_month = '2025-09-01';
        //                 $plans->save();




        //                 // ->update(['plan_next_month' => $qty]);
        //             }

        //         }
        //     }
        // }, $path);

        // dd('Import completed!');

        abort_if(Gate::denies('sap_stock_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        return $dataTable->render('sap_stock.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SapStock  $sapStock
     * @return \Illuminate\Http\Response
     */
    public function show(SapStock $sapStock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SapStock  $sapStock
     * @return \Illuminate\Http\Response
     */
    public function edit(SapStock $sapStock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SapStock  $sapStock
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SapStock $sapStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SapStock  $sapStock
     * @return \Illuminate\Http\Response
     */
    public function destroy(SapStock $sapStock)
    {
        //
    }
}

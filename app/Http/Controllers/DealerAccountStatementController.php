<?php

namespace App\Http\Controllers;

use App\DataTables\AccountStatementDataTable;
use App\Imports\AccountStatementImport;
use App\Models\Customers;
use App\Models\DealerAccountStatement;
use Google\Service\AdExchangeBuyer\Account;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Gate;
use Illuminate\Http\Response;
use PDF;

class DealerAccountStatementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(AccountStatementDataTable $dataTable, Request $request)
    {
        $fYears = getFinancialYears();
        return $dataTable->render('dealerAccountStatement.index', compact('fYears'));
    }

    public function upload(Request $request)
    {
        abort_if(Gate::denies('dealer_account_statement_upload'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        if (ob_get_contents()) ob_end_clean();
        ob_start();
        $update = Excel::import(new AccountStatementImport, request()->file('import_file'));
        return back();
    }

    public function download(Request $request)
    {
        if ($request->download == 'pdf') {
            $customer = Customers::find($request->customerid);
            $data = DealerAccountStatement::with('customer', 'branch')->where('bp_code', $customer->sap_code)->whereBetween('date', [$request->start_date, $request->end_date])->orderBy('date', 'asc')->get();

            $creditsum = $data->sum('credit');
            $debitsum = $data->sum('debit');
            $blancesum = $data->sum('balance');


            if ($data->count() > 0) {
                // return view('dealerAccountStatement.pdf', compact('data', 'request', 'creditsum', 'debitsum', 'blancesum'));
                $pdf = PDF::loadView('dealerAccountStatement.pdf', compact('data', 'request', 'creditsum', 'debitsum', 'blancesum'))
                    ->setPaper('a4', 'landscape');
                return $pdf->download('dealer_account_statement.pdf');
            } else {
                return redirect()->back()->with('message_danger', 'Account Statement not found')->withInput();
            }
        } else {
            abort_if(Gate::denies('dealer_account_statement_download'), Response::HTTP_FORBIDDEN, '403 Forbidden');
            return Excel::download(new AccountStatementExport, 'DealerAccountStatement.xlsx');
        }
    }
}

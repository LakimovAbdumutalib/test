<?php

namespace App\Http\Controllers;
use App\Models\Application;



use Illuminate\Http\Request;

class ApplicationController extends Controller
{
 public function index(Request $request)
{
    $query = Application::query();

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('product_type')) {
        $query->where('product_type', $request->product_type);
    }

    if ($request->filled('inn')) {
        $query->where('inn', 'like', '%' . $request->inn . '%');
    }

    $applications = $query
        ->orderByDesc('created_at')
        ->paginate(10)
        ->withQueryString();

    return view('applications.index', compact('applications'));
}




   public function create()
{
    return view('applications.create');
}


   public function store(Request $request)
{
    $data = $request->validate([
        'customer_full_name' => ['nullable', 'string', 'max:255'],
        'inn' => ['required', 'string', 'max:255'],
        'product_type' => ['required', 'in:card,deposit,credit'],
        'amount' => ['nullable', 'numeric'],
        'employee_comment' => ['nullable', 'string'],
    ]);

   
    if (in_array($data['product_type'], ['deposit', 'credit'], true)) {
        if (!isset($data['amount']) || $data['amount'] <= 0) {
            return back()->withErrors(['amount' => 'Для депозита/кредита сумма должна быть больше 0.'])->withInput();
        }
    }

    if ($data['product_type'] === 'card') {
        if (isset($data['amount']) && $data['amount'] !== null && $data['amount'] !== '') {
            return back()->withErrors(['amount' => 'Для карты сумма должна быть пустой.'])->withInput();
        }
        $data['amount'] = null;
    }

    $data['status'] = 'draft';

    Application::create($data);

    return redirect('/applications');
}


  public function edit($id)
{
    $application = Application::findOrFail($id);

    if ($application->status !== 'draft') {
        abort(403, 'Редактирование запрещено: заявка не в статусе draft.');
    }

    return view('applications.edit', compact('application'));
}


   public function update(Request $request, $id)
{
    $application = Application::findOrFail($id);

    if ($application->status !== 'draft') {
        abort(403, 'Редактирование запрещено: заявка не в статусе draft.');
    }

    $data = $request->validate([
        'customer_full_name' => ['nullable', 'string', 'max:255'],
        'inn' => ['required', 'string', 'max:255'],
        'product_type' => ['required', 'in:card,deposit,credit'],
        'amount' => ['nullable', 'numeric'],
        'employee_comment' => ['nullable', 'string'],
    ]);

    if (in_array($data['product_type'], ['deposit', 'credit'], true)) {
        if (!isset($data['amount']) || $data['amount'] <= 0) {
            return back()->withErrors(['amount' => 'Для депозита/кредита сумма должна быть больше 0.'])->withInput();
        }
    }

    if ($data['product_type'] === 'card') {
        if (isset($data['amount']) && $data['amount'] !== null && $data['amount'] !== '') {
            return back()->withErrors(['amount' => 'Для карты сумма должна быть пустой.'])->withInput();
        }
        $data['amount'] = null;
    }

   
    $application->update($data);

    return redirect('/applications');
}


   public function submit($id)
{
    $application = Application::findOrFail($id);

    if ($application->status !== 'draft') {
        abort(403, 'Подать заявку можно только из статуса draft.');
    }

   
    if (trim((string)$application->inn) === '') {
        return redirect('/applications')->withErrors(['inn' => 'ИНН не должен быть пустым.']);
    }

    if (in_array($application->product_type, ['deposit', 'credit'], true)) {
        if ($application->amount === null || $application->amount <= 0) {
            return redirect('/applications')->withErrors(['amount' => 'Для депозита/кредита сумма должна быть больше 0.']);
        }
    }

    if ($application->product_type === 'card') {
        if ($application->amount !== null && $application->amount !== '' && $application->amount != 0) {
            return redirect('/applications')->withErrors(['amount' => 'Для карты сумма должна быть пустой.']);
        }
       
        $application->amount = null;
    }

    $application->status = 'submitted';
    $application->save();

    return redirect('/applications');
}

}


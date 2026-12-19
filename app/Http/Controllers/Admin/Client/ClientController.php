<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\Admin\Client\Client;
use App\Models\Admin\Client\ClientCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware(function (Request $request, $next) {
            $permissions = json_decode($request->user()->permission ?? '{}', true);
            abort_unless(data_get($permissions, 'clients_all.client_manage') === 'client_manage', 403);

            return $next($request);
        });
    }

    public function index()
    {
        return view('admin.client.client.manage', [
            'clients' => Client::with('category')->latest('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return $this->form(new Client);
    }

    public function edit(Client $client)
    {
        return $this->form($client);
    }

    private function form(Client $client)
    {
        return view($client->exists ? 'admin.client.client.edit' : 'admin.client.client.index', [
            'client' => $client,
            'categories' => ClientCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Client $client)
    {
        return view('admin.client.client.detail', compact('client'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Client);
    }

    public function update(Request $request, Client $client)
    {
        return $this->save($request, $client);
    }

    private function save(Request $request, Client $client)
    {
        $fields = $request->validate([
            'client_category_id' => ['required', 'integer', 'exists:client_categories,id'],
            'company_name' => ['required', 'string', 'max:255'],
            'website_url' => ['required', 'url:http,https', 'max:2048'],
            'company_logo' => [$client->exists ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
            'company_logo_alt' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'status' => ['required', 'in:Publish,Draft'],
        ]);

        $old = $client->company_logo;
        $file = $request->file('company_logo');
        unset($fields['company_logo']);
        if ($file) {
            $fields['company_logo'] = $file->store('clients', 'public');
            if (! $fields['company_logo']) {
                return back()->withInput()->withErrors(['company_logo' => 'Could not save logo.']);
            }
        }

        try {
            $client->fill($fields)->saveOrFail();
        } catch (Throwable $exception) {
            if ($file) {
                $this->removeLogo($fields['company_logo']);
            }
            throw $exception;
        }

        if ($file) {
            $this->removeLogo($old);
        }

        return to_route('client.index')->with('message', 'Client saved.');
    }

    public function changeClientStatus(Client $client)
    {
        $client->update(['status' => $client->status === 'Publish' ? 'Draft' : 'Publish']);

        return back()->with('message', 'Client status updated.');
    }

    public function destroy(Client $client)
    {
        $client->deleteOrFail();
        $this->removeLogo($client->company_logo);

        return to_route('client.index')->with('message', 'Client deleted.');
    }

    private function removeLogo(?string $path): void
    {
        if ($path && str_starts_with($path, 'clients/')) {
            Storage::disk('public')->delete($path);
        }
    }
}

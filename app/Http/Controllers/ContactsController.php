<?php

namespace App\Http\Controllers;
use App\Models\Contacts;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


use Illuminate\Http\Request;

class ContactsController extends Controller
{

    /**
     * @return View
     */
    public function index(): View
    {

        $contacts = Contacts::latest()->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    /**
     *
     * @return View
     */

    public function create(): View
    {
        return view('contacts.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20'
        ]);

        Contacts::create($request->only(['name', 'phone']));
        return redirect()->route('contacts.index')->with('success', 'Contact created.');
    }

    /**
     * @param Contacts $contact
     */
    public function edit(Contacts $contact): View
    {
        return view('contacts.edit', compact('contact'));
    }

    /**
     * @param Request $request
     * @param Contacts $contact
     * @return RedirectResponse
     */
    public function update(Request $request, Contacts $contact): RedirectResponse
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20'
        ]);

        $contact->update($request->only(['name', 'phone']));
        return redirect()->route('contacts.index')->with('success', 'Contact updated.');
    }

    /**
     * @param Contacts $contact
     * @return RedirectResponse
     */
    public function destroy($contact_id): RedirectResponse
    {
        $contact = Contacts::find($contact_id);
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function contactimportXml(Request $request): RedirectResponse
    {

        $request->validate([
            'xml_file' => 'required|file'
        ]);


        $xmlContent = file_get_contents($request->file('xml_file')->getRealPath());
        $xml = simplexml_load_string($xmlContent);

        foreach ($xml->contact as $item) {
            Contacts::create([
                'name'  => (string) $item->name,
                'phone' => (string) $item->phone
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacts imported from XML.');
    }
}

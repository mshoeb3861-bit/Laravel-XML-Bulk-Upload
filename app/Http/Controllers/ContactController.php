<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;

class ContactController extends Controller
{
    // READ all
    public function index()
    {
        $contacts = Contact::orderBy('last_name')->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    // CREATE form
    public function create()
    {
        return view('contacts.create');
    }

    // STORE new contact
    public function store(StoreContactRequest $request)
    {
        Contact::create($request->validated());
    return redirect()->route('contacts.index')->with('status', 'Contact created!');
    }

    // READ one
    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    // EDIT form
    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    // UPDATE existing
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $contact->update($request->validated());
        return redirect()->route('contacts.index')
                         ->with('status', 'Contact updated.');
    }

    // DELETE
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')
                         ->with('status', 'Contact deleted.');
    }
	
	public function showImportForm()
	{
		return view('contacts.import');
	}

	public function importXml(Request $request)
	{

		$request->validate([
    'xml_file' => 'required|file|mimetypes:text/xml,application/xml,text/plain',
]);

		$xml = simplexml_load_file($request->file('xml_file')->getRealPath());

			foreach ($xml->contact as $contact) {
				Contact::updateOrCreate([
						'first_name' => (string) $contact->name,
						'phone'      => (string) $contact->phone,
					]
				);
			}

		return redirect()->route('contacts.index')->with('status', 'Contacts imported successfully!');
	}
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmailCampaignManual;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\Company;
use Illuminate\Http\Request;

class EmailCampaignManualDetailsController extends Controller
{
   public function api_list(Request $request, Company $company)
    {
        $emailCampaignId = $request->query('email_campaign_id');

        $records = EmailCampaignManual::where('company_id', $company->id)
                                    ->where('email_campaign_id', $emailCampaignId)
                                    ->orderBy('created_at', 'desc')
                                    ->get();

        return response()->json($records);
    }



    public function show () {

    }

    public function store(Company $company, Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'date' => 'required|date',
            'email_campaign_id' => 'required|exists:email_campaigns,id',
            'nombre' => 'required|string|max:255',
            'sent' => 'nullable|integer',
            'delivered' => 'nullable|integer',
            'bounced' => 'nullable|integer',
            'unique_opens' => 'nullable|integer',
            'unique_clicks' => 'nullable|integer',
            'replied' => 'nullable|integer',
            'unsubscribed' => 'nullable|integer',
            'total_clicks' => 'nullable|integer',
            'total_opens' => 'nullable|integer',
            'not_opened' => 'nullable|integer',
            'spam' => 'nullable|integer',
            'pc' => 'nullable|integer',
            'mobile' => 'nullable|integer',
        ]);

        $manual = EmailCampaignManual::create($validated);

        return response()->json([
            'message' => 'Registro guardado correctamente',
            'data' => $manual
        ]);
    }


    public function update(Company $company, Request $request, EmailCampaignManual $emailCampaignManual, $id)
    {
        $emailCampaignManual = EmailCampaignManual::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'date' => 'required|date',
            'email_campaign_id' => 'required|exists:email_campaigns,id',
            'nombre' => 'nullable|string|max:255',
            'sent' => 'nullable|integer',
            'delivered' => 'nullable|integer',
            'bounced' => 'nullable|integer',
            'unique_opens' => 'nullable|integer',
            'unique_clicks' => 'nullable|integer',
            'replied' => 'nullable|integer',
            'unsubscribed' => 'nullable|integer',
            'total_clicks' => 'nullable|integer',
            'total_opens' => 'nullable|integer',
            'not_opened' => 'nullable|integer',
            'spam' => 'nullable|integer',
            'pc' => 'nullable|integer',
            'mobile' => 'nullable|integer',
        ]);

        $emailCampaignManual->update($validated);

        return response()->json([
            'message' => 'Registro actualizado correctamente',
            'data' => $emailCampaignManual 
        ], 200); 
    }

   public function destroy(Company $company, $id)
    {
        $emailCampaignManual = EmailCampaignManual::where('company_id', $company->id)->findOrFail($id);

        $emailCampaignManual->delete();

        return response()->json(['message' => 'Registro eliminado correctamente.'], 200);
    }

}

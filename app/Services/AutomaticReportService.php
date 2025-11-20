<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Admin\EmailCampaign;
use Carbon\Carbon;


class AutomaticReportService
{

    private function createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
    {
        $query = DB::table('email_campaigns as ec')
            ->join('email_campaign_emails as ece', 'ec.id', '=', 'ece.email_campaign_id')
            ->leftJoin('email_campaign_email_data as eced', 'ece.id', '=', 'eced.email_campaign_email_id')
            ->where('ec.company_id', $company_id)
            ->whereIn('ec.type_campaign', [2, 3]) // 2=Automatico, 3=Trigger
            ->whereBetween('ece.created_at', [$startDate, $endDate]);

        // Filtro por campañas
        if (!empty($selected_campaign_ids)) {
            $query->whereIn('ec.id', $selected_campaign_ids);
        }

        return $query;
    }

    // Reporte de campañas automáticas
    public function generateReport(array $filters)
    {
        $company_id = $filters['company_id'];
        $startDate = $filters['startDate'];
        $endDate = $filters['endDate'];
        $selected_campaign_ids = $filters['selected_campaign_ids'];

        $baseQueryForDelivered = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids);
        $deliveredEmailIds = (clone $baseQueryForDelivered)->where('eced.event', 'delivered')->distinct('ece.id')->pluck('ece.id');

        $data_tables = $this->getCampaignsSummaryTable($company_id, $startDate, $endDate, $selected_campaign_ids);
        $line_day_graphic = $this->getLineChartData($company_id, $startDate, $endDate, $selected_campaign_ids);
        $devices_opened = $this->getDeviceData($company_id, $startDate, $endDate, $selected_campaign_ids);

        $clicks_table = $this->getLinksClickReport($company_id, $startDate, $endDate, $selected_campaign_ids, $deliveredEmailIds);
        $summary = $this->getOverallSummary($company_id, $startDate, $endDate, $selected_campaign_ids, $clicks_table, $deliveredEmailIds);
        
        $recent_opens = $this->getRecentOpens($company_id, $startDate, $endDate, $selected_campaign_ids, $deliveredEmailIds);

        return [
            'data_tables' => $data_tables,
            'line_day_graphic' => $line_day_graphic,
            'results' => $summary['uniq'],
            'devices_opened' => $devices_opened,
            'clicks_table' => $clicks_table,
            'summary' => $summary,
            'recent_opens' => $recent_opens
        ];
    }

    // Campañas automáticas disponibles para el filtro
    public function getAvailableTriggers($company_id)
    {
        return EmailCampaign::where('company_id', $company_id)
            ->whereIn('type_campaign', [2, 3])
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    // Tabla de resumen de campañas
    private function getCampaignsSummaryTable($company_id, $startDate, $endDate, $selected_campaign_ids)
    {
        // Lista de campañas base a analizar
        $campaignsQuery = EmailCampaign::where('company_id', $company_id)
            ->whereIn('type_campaign', [2, 3])
            ->select('id', 'name', 'email_content');

        if (!empty($selected_campaign_ids)) {
            $campaignsQuery->whereIn('id', $selected_campaign_ids);
        }
        
        $campaigns = $campaignsQuery->get();
        
        $reportData = [];

    
        foreach ($campaigns as $campaign) {
            
            $sentEmailIdsInPeriod = DB::table('email_campaign_emails as ece')
                ->join('email_campaign_email_data as eced', 'ece.id', '=', 'eced.email_campaign_email_id')
                ->where('ece.email_campaign_id', $campaign->id)
                ->where('eced.event', 'send')
                ->whereBetween('eced.created_at', [$startDate, $endDate])
                ->distinct('ece.id')
                ->pluck('ece.id');

            if ($sentEmailIdsInPeriod->isEmpty()) {
                continue;
            }

            $deliveredEmailIds = DB::table('email_campaign_email_data')
                ->whereIn('email_campaign_email_id', $sentEmailIdsInPeriod)
                ->where('event', 'delivered')
                ->distinct('email_campaign_email_id')
                ->pluck('email_campaign_email_id');

            $sends = $sentEmailIdsInPeriod->count();
            $delivered = $deliveredEmailIds->count();
            
            $opened_unique = DB::table('email_campaign_email_data')
                ->whereIn('email_campaign_email_id', $deliveredEmailIds)
                ->where('event', 'opened')
                ->distinct('email_campaign_email_id')
                ->count('email_campaign_email_id');

            $clicked_unique = DB::table('email_campaign_email_data')
                ->whereIn('email_campaign_email_id', $deliveredEmailIds) 
                ->where('event', 'clicked')
                ->distinct('email_campaign_email_id')
                ->count('email_campaign_email_id');
                
            $unsubscribed_unique = DB::table('email_campaign_email_data')
                ->whereIn('email_campaign_email_id', $sentEmailIdsInPeriod)
                ->where('event', 'unsubscribed')
                ->distinct('email_campaign_email_id')
                ->count('email_campaign_email_id');

            $emailContent = json_decode($campaign->email_content);

            $reportData[] = [
                '_id'       => $campaign->id,
                'name'      => $campaign->name,
                'subject'   => $emailContent->subject ?? 'N/A',
                'results'   => [
                    'send'          => $sends,
                    'delivered'     => $delivered,
                    'opened'        => $opened_unique,
                    'clicked'       => $clicked_unique,
                    'unsubscribed'  => $unsubscribed_unique
                ]
            ];
        }
        
        return collect($reportData);
    }

    // Gráfica de líneas
    private function getLineChartData($company_id, $startDate, $endDate, $selected_campaign_ids)
    {
        $baseQueryForDelivered = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids);
        $deliveredEmailIds = (clone $baseQueryForDelivered)->where('eced.event', 'delivered')->distinct('ece.id')->pluck('ece.id');

        $opens_by_day = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
            ->where('eced.event', 'opened')
            ->whereIn('ece.id', $deliveredEmailIds)
            ->select(DB::raw("DATE_FORMAT(eced.created_at, '%Y-%m-%d') as g_label"), DB::raw('COUNT(DISTINCT ece.id) as total'))
            ->groupBy('g_label')->pluck('total', 'g_label');

        $sends_by_day = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
            ->select(DB::raw("DATE_FORMAT(ece.created_at, '%Y-%m-%d') as g_label"), DB::raw('COUNT(DISTINCT ece.id) as total'))
            ->groupBy('g_label')->pluck('total', 'g_label');
        
        return [
            'opens' => $opens_by_day->map(fn($total, $label) => ['g_label' => $label, 'total' => $total])->values(),
            'sends' => $sends_by_day->map(fn($total, $label) => ['g_label' => $label, 'total' => $total])->values()
        ];
    }
    
    // Apertura por tipo de dispositivo
    private function getDeviceData($company_id, $startDate, $endDate, $selected_campaign_ids) {

        // Correos entregados
        $deliveredEmailIds = DB::table('email_campaigns as ec')
            ->join('email_campaign_emails as ece', 'ec.id', '=', 'ece.email_campaign_id')
            ->join('email_campaign_email_data as eced', 'ece.id', '=', 'eced.email_campaign_email_id')
            ->where('ec.company_id', $company_id)
            ->whereBetween('ece.created_at', [$startDate, $endDate])
            ->where('eced.event', 'delivered')
            ->when(!empty($selected_campaign_ids), function ($query) use ($selected_campaign_ids) {
                return $query->whereIn('ec.id', $selected_campaign_ids);
            })
            ->distinct('ece.id')
            ->pluck('ece.id');

        if ($deliveredEmailIds->isEmpty()) {
            $empty_totals = ['mobile' => 0, 'desktop' => 0, 'browser' => 0, 'tablet' => 0, 'other' => 0];
            return [
                'totals' => $empty_totals,
                'percentages' => $empty_totals
            ];
        }

        // Eventos de apertura
        $opened_events = DB::table('email_campaign_email_data as eced')
            ->whereIn('eced.email_campaign_email_id', $deliveredEmailIds)
            ->where('eced.event', 'opened')
            ->orderBy('eced.created_at', 'asc')
            ->get()
            ->unique('email_campaign_email_id');

        $counts = $opened_events->map(function ($event) {
                $client_info = json_decode($event->client_info);
                $deviceType = $client_info->{'device-type'} ?? 'unknown';
                return strtolower(trim($deviceType));
            })
            ->countBy();
            
        $mobile = $counts->get('mobile', 0);
        $desktop = $counts->get('desktop', 0);
        $browser = $counts->get('browser', 0);
        $tablet = $counts->get('tablet', 0);
        $other = $counts->get('unknown', 0) + $counts->get('other', 0);

        // Total de dispositivos
        $totalDevices = $mobile + $desktop + $browser + $tablet + $other;

        // Porcentajes para cada dispositivo
        $percentages = [
            'mobile'  => $totalDevices > 0 ? round(($mobile / $totalDevices) * 100, 1) : 0,
            'desktop' => $totalDevices > 0 ? round(($desktop / $totalDevices) * 100, 1) : 0,
            'browser' => $totalDevices > 0 ? round(($browser / $totalDevices) * 100, 1) : 0,
            'tablet'  => $totalDevices > 0 ? round(($tablet / $totalDevices) * 100, 1) : 0,
            'other'   => $totalDevices > 0 ? round(($other / $totalDevices) * 100, 1) : 0,
        ];

        return [
            'totals' => [
                'mobile'  => $mobile,
                'desktop' => $desktop,
                'browser' => $browser,
                'tablet'  => $tablet,
                'other'   => $other,
            ],
            'percentages' => $percentages
        ];
    }

    // Reporte de clics por cada URL
    private function getLinksClickReport($company_id, $startDate, $endDate, $selected_campaign_ids, $deliveredEmailIds)
    {
        $links = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
            ->where('eced.event', 'clicked')
            ->whereIn('ece.id', $deliveredEmailIds)
            ->select(
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(eced.client_info, "$.url")) as url'),
                DB::raw('COUNT(ece.id) as total'),
                DB::raw('COUNT(DISTINCT ece.id) as uniqs')
            )
            ->groupBy('url')
            ->orderBy('uniqs', 'desc')
            ->get();
            
        return [
            'links' => $links,
            'uniqs' => $links->sum('uniqs'),
            'total' => $links->sum('total'),
        ];
    }
    
    // Resumen de la campaña
    public function getOverallSummary($company_id, $startDate, $endDate, $selected_campaign_ids, $clicks_table, $deliveredEmailIds) {
        $deliveredCount = $deliveredEmailIds->count();
        
        $queryForDelivered = $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
                                    ->whereIn('ece.id', $deliveredEmailIds);

        $totalOpensCount = (clone $queryForDelivered)->where('eced.event', 'opened')->count();
        $uniqOpensCount = (clone $queryForDelivered)->where('eced.event', 'opened')->distinct('ece.id')->count();

        $uniqClicksCount = (clone $queryForDelivered)->where('eced.event', 'clicked')->distinct('ece.id')->count();

        $sendsQuery = DB::table('email_campaigns as ec')
            ->join('email_campaign_emails as ece', 'ec.id', '=', 'ece.email_campaign_id')
            ->join('email_campaign_email_data as eced', 'ece.id', '=', 'eced.email_campaign_email_id')
            ->where('ec.company_id', $company_id)
            ->whereIn('ec.type_campaign', [2, 3])
            ->where('eced.event', 'send')
            ->whereBetween('eced.created_at', [$startDate, $endDate]);

        if (!empty($selected_campaign_ids)) {
            $sendsQuery->whereIn('ec.id', $selected_campaign_ids);
        }
        $sendsCount = $sendsQuery->distinct('ece.id')->count();

        $bouncedCount = $sendsCount - $deliveredCount;
        
        $last_open = (clone $queryForDelivered)->where('eced.event', 'opened')->latest('eced.created_at')->value('eced.created_at');
        $last_click = (clone $queryForDelivered)->where('eced.event', 'clicked')->latest('eced.created_at')->value('eced.created_at');

        $notOpenedCount = $deliveredCount - $uniqOpensCount;

        return [
            'totals' => [
                'sends' => $sendsCount,
                'delivered' => $deliveredCount,
                'bounced' => max(0, $bouncedCount),
                'opens' => $uniqOpensCount,
                'opens_total' => $totalOpensCount,
                'not_opened' => $notOpenedCount,
            ],
            'percentages' => [
                'opens' => $deliveredCount > 0 ? round(($uniqOpensCount / $deliveredCount) * 100, 1) : 0,
                'not_opened' => $deliveredCount > 0 ? round(($notOpenedCount / $deliveredCount) * 100, 1) : 0,
            ],
            'uniq' => [
                'opened' => $uniqOpensCount,
                'clicks' => $uniqClicksCount,
            ],
            'last_action' => [
                'open' => $last_open ? Carbon::parse($last_open)->timestamp : 'N/A',
                'click' => $last_click ? Carbon::parse($last_click)->timestamp : 'N/A',
            ]
        ];
    }

    // Últimos correos abiertos
    private function getRecentOpens($company_id, $startDate, $endDate, $selected_campaign_ids, $deliveredEmailIds, $limit = 10)
    {
        return $this->createBaseQuery($company_id, $startDate, $endDate, $selected_campaign_ids)
            ->join('leads', 'ece.lead_id', '=', 'leads.id')
            ->where('eced.event', 'opened')
            ->whereIn('ece.id', $deliveredEmailIds)
            ->select('leads.email', 'eced.created_at as created')
            ->latest('eced.created_at')
            ->distinct()
            ->limit($limit)
            ->get()->map(function($row){
                return [
                    'email' => $row->email,
                    'created' => (object)['sec' => Carbon::parse($row->created)->timestamp]
                ];
            });
    }
    
    // Detalle de la campaña
    public function getCampaignDetailReport($campaignId, $startDate = null, $endDate = null) {
        $query = DB::table('email_campaign_emails as ece')
            ->join('email_campaign_email_data as eced', 'ece.id', '=', 'eced.email_campaign_email_id')
            ->join('leads', 'ece.lead_id', '=', 'leads.id')
            ->where('ece.email_campaign_id', $campaignId)
            ->select('leads.email', 'eced.event', 'eced.created_at', 'ece.id as email_campaign_email_id')
            ->orderBy('eced.created_at', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('eced.created_at', [$startDate, $endDate]);
        }

        $events = $query->get();
        $groupedEvents = $events->groupBy('event');

        $response = [
            'send'               => ['title' => 'Enviados', 'total' => 0, 'recipients' => []],
            'delivered'          => ['title' => 'Entregados', 'total' => 0, 'recipients' => []],
            'opened'             => ['title' => 'Abiertos', 'total' => 0, 'recipients' => []],
            'clicked'            => ['title' => 'Clics', 'total' => 0, 'recipients' => []],
            'failed_permanent'   => ['title' => 'Hard Bounce', 'total' => 0, 'recipients' => []],
            'failed_temporary'   => ['title' => 'Bounces', 'total' => 0, 'recipients' => []],
            'complained'         => ['title' => 'Reportes Spam', 'total' => 0, 'recipients' => []],
            'unsubscribed'       => ['title' => 'Desuscritos', 'total' => 0, 'recipients' => []],
        ];

        $deliveredEmailIds = collect($groupedEvents->get('delivered'))
                            ->pluck('email_campaign_email_id')
                            ->unique();

        foreach ($groupedEvents as $eventName => $eventCollection) {
            if (array_key_exists($eventName, $response)) {
                
                if ($eventName === 'clicked' || $eventName === 'opened') {
                    $eventCollection = $eventCollection->whereIn('email_campaign_email_id', $deliveredEmailIds);
                }

                $response[$eventName]['total'] = $eventCollection->count();

                $response[$eventName]['recipients'] = $eventCollection->map(function ($item) {
                    return [
                        'email'   => $item->email,
                        'created' => (object)['sec' => Carbon::parse($item->created_at)->timestamp]
                    ];
                })->values()->all();
            }
        }
        return $response;
    }
}
<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AutomaticReportService;
use App\Models\Admin\EmailCampaign;
use App\Models\Admin\Company;
use App\Models\Admin\DataSource;
use App\Models\Admin\DataSourceRegisterDetail;
use App\Models\Admin\DataSourceRegister;
use App\Models\Admin\InputField;
use App\Models\Admin\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function dashboard(Request $request) {
        $dateParams = [];
        $isHistorical = $request->has('historical') && $request->input('historical') === 'true';

        if (!$isHistorical && $request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources['survey'] ?? collect();
        $wifi_list = $type_data_sources['wifi'] ?? collect();
        $api_list = $type_data_sources['api'] ?? collect();
        $legacy_list = $type_data_sources['legacy'] ?? collect();

        Carbon::setLocale('es');
        $now = Carbon::now();

        if ($isHistorical) {
            $start_date = null;
            $end_date = null;
            $title_periodo = 'Histórico - Todos los registros';
            $start_date_lm = null;
            $end_date_lm = null;
            $start_date_ly = null;
            $end_date_ly = null;
        } elseif ($request->has('start_date') && $request->has('end_date')) {
            $start_date = Carbon::createFromFormat('Y-m-d', $request->input('start_date'))->startOfDay();
            $end_date = Carbon::createFromFormat('Y-m-d', $request->input('end_date'))->endOfDay();
            $title_periodo = $start_date->translatedFormat('d/m/Y') . ' - ' . $end_date->translatedFormat('d/m/Y');

            $start_date_lm = $start_date->copy()->subMonth();
            $end_date_lm = $end_date->copy()->subMonth()->endOfDay();
            if ($end_date_lm < $start_date_lm) {
                 $end_date_lm = $start_date_lm->copy()->endOfMonth()->endOfDay();
                 if ($end_date_lm < $start_date_lm) {
                     $end_date_lm = $start_date->copy()->subMonth()->endOfMonth()->endOfDay();
                 }
            }

            $start_date_ly = $start_date->copy()->subYear();
            $end_date_ly = $end_date->copy()->subYear()->endOfDay();
            if ($end_date_ly < $start_date_ly) {
                $end_date_ly = $start_date_ly->copy()->endOfYear()->endOfDay();
                  if ($end_date_ly < $start_date_ly) {
                      $end_date_ly = $start_date->copy()->subYear()->month($end_date->month)->day($end_date->day)->endOfDay();
                }
            }
        } else {
            $start_date = $now->copy()->startOfMonth();
            $end_date = $now->copy()->endOfDay();
            $title_periodo = $start_date->translatedFormat('d/m/Y') . ' - ' . $end_date->translatedFormat('d/m/Y');

            $start_date_lm = $start_date->copy()->subMonth();
            $end_date_lm = $end_date->copy()->subMonth()->endOfDay();
             if ($end_date_lm < $start_date_lm) {
                 $end_date_lm = $start_date_lm->copy()->endOfMonth()->endOfDay();
                 if ($end_date_lm < $start_date_lm) {
                     $end_date_lm = $start_date->copy()->subMonth()->endOfMonth()->endOfDay();
                 }
            }
            $start_date_ly = $start_date->copy()->subYear();
            $end_date_ly = $end_date->copy()->subYear()->endOfDay();
             if ($end_date_ly < $start_date_ly) {
                $end_date_ly = $start_date_ly->copy()->endOfYear()->endOfDay();
                  if ($end_date_ly < $start_date_ly) {
                      $end_date_ly = $start_date->copy()->subYear()->month($end_date->month)->day($end_date->day)->endOfDay();
                }
            }
        }

        $top_totals = [];
        $top_totals['base_datos']['now'] = $this->getCompanyDataQuery('lead_unique_count', $company_id, $start_date, $end_date);
        $top_totals['base_datos']['lm']  = ($isHistorical || !$start_date_lm || !$end_date_lm) ? 0 : $this->getCompanyDataQuery('lead_unique_count', $company_id, $start_date_lm, $end_date_lm);
        $top_totals['base_datos']['ly']  = ($isHistorical || !$start_date_ly || !$end_date_ly) ? 0 : $this->getCompanyDataQuery('lead_unique_count', $company_id, $start_date_ly, $end_date_ly);

        $top_totals['encuestas']['now'] = $this->getCompanyDataQuery('survey', $company_id, $start_date, $end_date);
        $top_totals['encuestas']['lm']  = ($isHistorical || !$start_date_lm || !$end_date_lm) ? 0 : $this->getCompanyDataQuery('survey', $company_id, $start_date_lm, $end_date_lm);
        $top_totals['encuestas']['ly']  = ($isHistorical || !$start_date_ly || !$end_date_ly) ? 0 : $this->getCompanyDataQuery('survey', $company_id, $start_date_ly, $end_date_ly);
        $top_totals['encuestas']['unicos'] = $this->getUniqueContactsForDataSource($company_id, 'survey', $start_date, $end_date);

        $top_totals['wifi']['now'] = $this->getCompanyDataQuery('wifi', $company_id, $start_date, $end_date);
        $top_totals['wifi']['lm']  = ($isHistorical || !$start_date_lm || !$end_date_lm) ? 0 : $this->getCompanyDataQuery('wifi', $company_id, $start_date_lm, $end_date_lm);
        $top_totals['wifi']['ly']  = ($isHistorical || !$start_date_ly || !$end_date_ly) ? 0 : $this->getCompanyDataQuery('wifi', $company_id, $start_date_ly, $end_date_ly);
        $top_totals['wifi']['unicos'] = $this->getUniqueContactsForDataSource($company_id, 'wifi', $start_date, $end_date);

        $top_totals['base_inicial'] = Lead::whereHas('dataSourceRegisters.dataSource', function($query) use ($company_id) {
            $query->where('type', 'legacy')
                  ->where('company_id', $company_id);
        })->distinct('email')->count('email');

        $leads_count_current_period = $top_totals['base_datos']['now'];
        $survey_responses_count_current_period = $top_totals['encuestas']['now'];
        $wifi_responses_count_current_period = $top_totals['wifi']['now'];

        // Respuestas y Conexiones

        $responses_connections_query = DB::table('data_source_registers')
            ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
            ->where('data_sources.company_id', $company_id)
            ->whereIn('data_sources.type', ['survey', 'wifi']);

        if (!$isHistorical && $start_date && $end_date) {
            $responses_connections_query->whereBetween('data_source_registers.created_at', [$start_date, $end_date]);
        }

        $days_in_period = ($start_date && $end_date) ? $end_date->diffInDays($start_date) : 0;
        $type_graphic = 'day';
        $tickOptions = 'DD/MM/YYYY';
        $selectRawExpression = 'DATE(data_source_registers.created_at) as date, count(*) as count';
        $groupByExpression = DB::raw("DATE(data_source_registers.created_at)");

        if ($isHistorical) {
            $type_graphic = 'month';
            $tickOptions = 'MM/YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01') as date, COUNT(*) as count";
            $groupByExpression = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01')");
        } elseif (($days_in_period > 14) && ($days_in_period < 62)) {
        }
        if($days_in_period > 61 && $days_in_period <=360){
            $type_graphic = 'month';
            $tickOptions = 'MM/YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01') as date, COUNT(*) as count";
            $groupByExpression = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01')");
        }
        if($days_in_period > 360 && !$isHistorical){
            $type_graphic = 'year';
            $tickOptions = 'YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-01-01') as date, COUNT(*) as count";
            $groupByExpression = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-01-01')");
        }

        $responses_connections_chart_data = $responses_connections_query
            ->selectRaw($selectRawExpression)
            ->groupBy($groupByExpression)
            ->orderBy('date', 'asc')
            ->get();

        $changes = [
            'base_datos' => ['lm' => 0, 'ly' => 0],
            'encuestas'  => ['lm' => 0, 'ly' => 0],
            'wifi'       => ['lm' => 0, 'ly' => 0],
        ];
        if (!$isHistorical) {
            $changes['base_datos']['lm'] = $this->calculateChange($top_totals['base_datos']['lm'], $top_totals['base_datos']['now']);
            $changes['base_datos']['ly'] = $this->calculateChange($top_totals['base_datos']['ly'], $top_totals['base_datos']['now']);
            $changes['encuestas']['lm']  = $this->calculateChange($top_totals['encuestas']['lm'], $top_totals['encuestas']['now']);
            $changes['encuestas']['ly']  = $this->calculateChange($top_totals['encuestas']['ly'], $top_totals['encuestas']['now']);
            $changes['wifi']['lm']       = $this->calculateChange($top_totals['wifi']['lm'], $top_totals['wifi']['now']);
            $changes['wifi']['ly']       = $this->calculateChange($top_totals['wifi']['ly'], $top_totals['wifi']['now']);
        }

        // Contactos nuevos / Base de datos
        $newContacts = [];
        if ($isHistorical) {
            $count = $this->getCompanyDataQuery('lead_unique_count', $company_id, null, null);
            $newContacts = ['total' => $count, 'contacts' => []];

        } else {
            $count = $this->getCompanyDataQuery('lead_unique_count', $company_id, $start_date, $end_date);
            $records = $this->getCompanyDataQuery('lead_unique_records', $company_id, $start_date, $end_date);

            $newContacts = [
                'total' => $count,
                'contacts' => $records->map(function ($contact) {
                    return [
                        'name' => $contact->name,
                        '_id' => $contact->email,
                        'created' => Carbon::parse($contact->created_at),
                        'update' => Carbon::parse($contact->updated_at),
                    ];
                })
            ];
        }

        // Frecuencia de visita
        $bindings = [$company_id];
        $dateFilterSql = "";
        if (!$isHistorical && $start_date && $end_date) {
            $dateFilterSql = "AND dsr.created_at BETWEEN ? AND ?";
            $bindings[] = $start_date;
            $bindings[] = $end_date;
        }
        $frequency_sub_query = "
            SELECT
                dsr.lead_id,
                CASE
                    WHEN COUNT(dsr.id) <= 10 THEN COUNT(dsr.id)
                    ELSE 11
                END as visits_in_period
            FROM data_source_registers dsr
            JOIN data_sources ds ON dsr.data_source_id = ds.id
            WHERE ds.company_id = ? {$dateFilterSql}
            GROUP BY dsr.lead_id";

        $new_leads_frequency = DB::table(DB::raw("({$frequency_sub_query}) as lead_visits"))
            ->setBindings($bindings)
            ->selectRaw('visits_in_period, COUNT(DISTINCT lead_id) as contacts')
            ->groupBy('visits_in_period')
            ->orderBy('visits_in_period', 'desc')
            ->get();

        $grouped_frequency_details_query = DB::table('leads as l')
            ->join('data_source_registers as dsr', 'l.id', '=', 'dsr.lead_id')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->select([
                'l.id',
                'l.name',
                'l.email',
                DB::raw('CASE
                            WHEN COUNT(dsr.id) <= 10 THEN COUNT(dsr.id)
                            ELSE 11
                        END as visits'),
                DB::raw('MAX(dsr.created_at) as last_visit')
            ])
            ->where('l.company_id', '=', $company_id)
            ->where('ds.company_id', '=', $company_id);
        if (!$isHistorical && $start_date && $end_date) {
            $grouped_frequency_details_query->whereBetween('dsr.created_at', [$start_date, $end_date]);
        }
        $grouped_frequency_details = $grouped_frequency_details_query
            ->groupBy('l.id', 'l.name', 'l.email')
            ->havingRaw('COUNT(dsr.id) > 0')
            ->get();

        // Horarios de captación

        $hourly_data_query = DB::table('data_source_registers as dsr')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->where('ds.company_id', $company_id);
        if (!$isHistorical && $start_date && $end_date) {
            $hourly_data_query->whereBetween('dsr.created_at', [$start_date, $end_date]);
        }
        $hourly_data = $hourly_data_query
            ->selectRaw('HOUR(dsr.created_at) as hour_of_day, count(*) as count')
            ->groupBy('hour_of_day')
            ->orderBy('hour_of_day', 'asc')
            ->get();

        $hourly_counts_processed = [
            'early' => 0, 'morning' => 0, 'midday' => 0,
            'afternoon' => 0, 'night' => 0,
        ];
        $total_overall_count = 0;

        foreach ($hourly_data as $h) {
            $hour = (int)$h->hour_of_day;
            $count = (int)$h->count;
            $total_overall_count += $count;

            if ($hour >= 0 && $hour <= 5) {
                $hourly_counts_processed['early'] += $count;
            } elseif ($hour >= 6 && $hour <= 11) {
                $hourly_counts_processed['morning'] += $count;
            } elseif ($hour >= 12 && $hour <= 15) {
                $hourly_counts_processed['midday'] += $count;
            } elseif ($hour >= 16 && $hour <= 19) {
                $hourly_counts_processed['afternoon'] += $count;
            } elseif ($hour >= 20 && $hour <= 23) {
                $hourly_counts_processed['night'] += $count;
            }
        }

        $style_definitions = [
            'early'     => ['label' => 'Madrugada', 'color' => '#3498DB', 'hover' => '#49A9EA', 'class' => 'blue'],
            'morning'   => ['label' => 'Mañana',    'color' => '#26B99A', 'hover' => '#36CAAB', 'class' => 'green'],
            'midday'    => ['label' => 'Medio día', 'color' => '#9B59B6', 'hover' => '#B370CF', 'class' => 'purple'],
            'afternoon' => ['label' => 'Tarde',     'color' => '#F39C12', 'hover' => '#F5AB35', 'class' => 'orange'],
            'night'     => ['label' => 'Noche',     'color' => '#E74C3C', 'hover' => '#E95E4F', 'class' => 'red'],
        ];

        $horarios_captacion_chart_data_final = [];
        foreach ($style_definitions as $period_key => $style) {
            $count = $hourly_counts_processed[$period_key];
            $horarios_captacion_chart_data_final[] = [
                'label' => $style['label'],
                'total' => $count,
                'percent' => ($total_overall_count > 0) ? round(($count / $total_overall_count) * 100) : 0,
                'class' => $style['class'],
                'color' => $style['color'],
                'hover' => $style['hover'],
            ];
        }
        $hours_chart_data = [
            'data' => $horarios_captacion_chart_data_final,
            'total' => $total_overall_count
        ];

        // Captación por días de la semana

        $weekly_data_query = DB::table('data_source_registers as dsr')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->where('ds.company_id', $company_id);
        if (!$isHistorical && $start_date && $end_date) {
            $weekly_data_query->whereBetween('dsr.created_at', [$start_date, $end_date]);
        }
        $weekly_data = $weekly_data_query
            ->selectRaw('DAYOFWEEK(dsr.created_at) as day_of_week, count(*) as count')
            ->groupBy('day_of_week')
            ->orderBy('day_of_week', 'asc')
            ->get();

        $week_chart_data = array_fill(1, 7, 0);
        foreach ($weekly_data as $day_data) {
            if (isset($week_chart_data[$day_data->day_of_week])) {
                $week_chart_data[$day_data->day_of_week] = (int)$day_data->count;
            }
        }

        // Impresiones - Interacciones

        $interactions_data = [];
        $impressions_data = [];

        $wifi_interactions_query = DB::table('data_source_registers as dsr')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->where('ds.company_id', $company_id)
            ->where('ds.type', 'wifi');
        if (!$isHistorical && $start_date && $end_date) {
            $wifi_interactions_query->whereBetween('dsr.created_at', [$start_date, $end_date]);
        }
        $interactions_data['Wi-Fi'] = $wifi_interactions_query->count();
        $impressions_data['Wi-Fi'] = $interactions_data['Wi-Fi'] * 2;

        $survey_interactions_query = DB::table('data_source_registers as dsr')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->where('ds.company_id', $company_id)
            ->where('ds.type', 'survey');
        if (!$isHistorical && $start_date && $end_date) {
            $survey_interactions_query->whereBetween('dsr.created_at', [$start_date, $end_date]);
        }
        $interactions_data['Encuestas'] = $survey_interactions_query->count();
        $impressions_data['Encuestas'] = $interactions_data['Encuestas'] * 2;

        $email_interactions_query = DB::table('email_campaigns as ec')
            ->join('email_campaign_emails as ece', 'ec.id', '=', 'ece.email_campaign_id')
            ->where('ec.status', 'enable')
            ->where('ec.company_id', $company_id)
            ->where('ece.status', 'send');
        if (!$isHistorical && $start_date && $end_date) {
            $email_interactions_query->whereBetween('ece.created_at', [$start_date, $end_date]);
        }
        $interactions_data['Emails'] = $email_interactions_query->count();
        $impressions_data['Emails'] = $interactions_data['Emails'] * 2;

        $interactions_chart_labels = array_keys($interactions_data);
        $interactions_chart_values = array_values($interactions_data);
        $impressions_chart_labels = array_keys($impressions_data);
        $impressions_chart_values = array_values($impressions_data);
        $total_interactions_count = array_sum($interactions_chart_values);
        $total_impressions_count = array_sum($impressions_chart_values);

        $response_array = [
            'top_totals' => $top_totals,
            'changes' => $changes,
            'graphic' => $responses_connections_chart_data,
            'type_graphic' => $type_graphic,
            'tickOptions' => $tickOptions,
            'title_periodo' => $title_periodo,
            'request_input' => $request->all(),
            'newContacts' => $newContacts,
            'frecuency' => $new_leads_frequency,
            'frecuency_details_for_modal' => $grouped_frequency_details,
            'hours_chart_data' => $hours_chart_data,
            'week_chart_data' => $week_chart_data,
            'interactions_chart_labels' => $interactions_chart_labels,
            'interactions_chart_values' => $interactions_chart_values,
            'total_interactions_count' => $total_interactions_count,
            'impressions_chart_labels' => $impressions_chart_labels,
            'impressions_chart_values' => $impressions_chart_values,
            'total_impressions_count' => $total_impressions_count,
            'is_historical' => $isHistorical,
        ];

        if ($request->ajax()) {
            return response()->json(['data' => $response_array]);
        }

        return view('User.index', compact(
            'company_data',
            'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'response_array',
            'leads_count_current_period',
            'survey_responses_count_current_period',
            'wifi_responses_count_current_period',
            'dateParams'
        ));
    }

    private function calculateChange($last, $current) {
        if ($last == 0 && $current == 0) {
            return 0;
        } elseif ($last == 0) {
            return 100;
        } else {
            return round((($current - $last) / $last) * 100);
        }
    }

    private function getCompanyDataQuery($type, $company_id, $start_date, $end_date) {
        $queryBuilder = null;
        if ($type === 'lead_unique_count') {
            $queryBuilder = DB::table('leads')
                ->where('company_id', $company_id);
            if ($start_date && $end_date) {
                $queryBuilder->whereBetween('created_at', [$start_date, $end_date]);
            }
            return $queryBuilder->distinct('email')->count('email');

        } elseif ($type === 'lead_unique_records') {
            $queryBuilder = DB::table('leads')
                ->select([
                    'email',
                    DB::raw('MAX(name) as name'),
                    DB::raw('MIN(leads.created_at) as created_at'),
                    DB::raw('MAX(leads.updated_at) as updated_at')
                ])
                ->where('company_id', '=', $company_id);

            if ($start_date && $end_date) {
                $queryBuilder->whereBetween('created_at', [$start_date, $end_date]);
            }

            return $queryBuilder->groupBy('email')->get();

        } else {
            $queryBuilder = DB::table('data_source_registers')
                ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
                ->where('data_sources.type', $type)
                ->where('data_sources.company_id', $company_id);
            if ($start_date && $end_date) {
                $queryBuilder->whereBetween('data_source_registers.created_at', [$start_date, $end_date]);
            }
            return $queryBuilder->count();
        }
    }

    private function getUniqueContactsForDataSource($company_id, $dataSourceType, $start_date, $end_date) {
        $queryBuilder = DB::table('leads')
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
            ->where('data_sources.type', $dataSourceType)
            ->where('data_sources.company_id', $company_id);

        if ($start_date && $end_date) {
            $queryBuilder->whereBetween('data_source_registers.created_at', [$start_date, $end_date]);
        }
        return $queryBuilder->distinct('leads.email')->count('leads.email');
    }

    public function service(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources->get('survey', collect());
        $wifi_list = $type_data_sources->get('wifi', collect());
        $api_list = $type_data_sources->get('api', collect());
        $legacy_list = $type_data_sources->get('legacy', collect());

        $data_sources_list = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth(); // Por defecto: inicio del mes actual

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay(); // Por defecto: fin del día actual

        // Filtro de Data Source (Medios de captación)
        $selectedDataSourceIds = (array) $request->input('filter_events', []);
        $selectedDataSourceIds = array_filter($selectedDataSourceIds);

        // Consulta principal
        $query = DB::table('input_fields as inf')
            ->join('data_source_register_details as dsrd', 'inf.id_field', '=', 'dsrd.id_field')
            ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->where('inf.company_id', $company_id)
            ->where('inf.type', 'rating') // Solo campos de tipo rating
            ->whereNotNull('dsrd.value')
            ->whereRaw('dsrd.value REGEXP ?', ['^[0-9]+$']);

        // Filtro de fecha
        $query->whereBetween('dsr.created_at', [$startDate, $endDate]);

        // Filtro de Medios de Captación
        if (!empty($selectedDataSourceIds)) {
            $query->whereIn('dsr.data_source_id', $selectedDataSourceIds);
        }

        // Conteos por categoría de respuesta
        $results = $query->select(
            'inf.id_field',
            'inf.label',
            DB::raw('COUNT(dsrd.value) AS total_general'),
            DB::raw('SUM(CASE WHEN CAST(dsrd.value AS UNSIGNED) = 10 THEN 1 ELSE 0 END) AS total_excelente'),
            DB::raw('SUM(CASE WHEN CAST(dsrd.value AS UNSIGNED) BETWEEN 8 AND 9 THEN 1 ELSE 0 END) AS total_bueno'),
            DB::raw('SUM(CASE WHEN CAST(dsrd.value AS UNSIGNED) BETWEEN 6 AND 7 THEN 1 ELSE 0 END) AS total_regular'),
            DB::raw('SUM(CASE WHEN CAST(dsrd.value AS UNSIGNED) BETWEEN 3 AND 5 THEN 1 ELSE 0 END) AS total_malo'),
            DB::raw('SUM(CASE WHEN CAST(dsrd.value AS UNSIGNED) BETWEEN 1 AND 2 THEN 1 ELSE 0 END) AS total_pesimo'),
            DB::raw('SUM(CAST(dsrd.value AS UNSIGNED)) as suma_total_puntos')
        )
        ->groupBy('inf.id_field', 'inf.label')
        ->orderBy('inf.label')
        ->get();

        // Totales, porcentajes y promedios
        $questionsData = $results->map(function ($item) {
            $totalGeneral = (int) ($item->total_general ?? 0);
            $totalExcelente = (int) ($item->total_excelente ?? 0);
            $totalBueno = (int) ($item->total_bueno ?? 0);
            $totalRegular = (int) ($item->total_regular ?? 0);
            $totalMalo = (int) ($item->total_malo ?? 0);
            $totalPesimo = (int) ($item->total_pesimo ?? 0);
            $sumaTotalPuntos = (int) ($item->suma_total_puntos ?? 0);

            if ($totalGeneral === 0) {
                return null;
            }

            $totalsArray = [
                'excelente' => $totalExcelente,
                'bueno'     => $totalBueno,
                'regular'   => $totalRegular,
                'malo'      => $totalMalo,
                'pesimo'    => $totalPesimo,
            ];

            $percentagesArray = [
                'excelente' => round(($totalExcelente / $totalGeneral) * 100, 2),
                'bueno'     => round(($totalBueno / $totalGeneral) * 100, 2),
                'regular'   => round(($totalRegular / $totalGeneral) * 100, 2),
                'malo'      => round(($totalMalo / $totalGeneral) * 100, 2),
                'pesimo'    => round(($totalPesimo / $totalGeneral) * 100, 2),
            ];

            $promedioGral = round((float)$sumaTotalPuntos / $totalGeneral);

            return [
                'id_field'      => $item->id_field,
                'label'         => $item->label,
                'total_general' => $totalGeneral,
                'totals'        => $totalsArray,
                'percentages'   => $percentagesArray,
                'promedio_gral' => $promedioGral,
                'sumatoria'     => $sumaTotalPuntos
            ];
        })->filter();

        if ($request->ajax()) {
            return response()->json([
                'questionsData' => $questionsData->values(),
            ]);
        }

        return view('User.service', compact(
            'company_data',
            'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'questionsData',
            'data_sources_list',
            'dateParams',
            'btnBack'
        ));
    }

    public function questions_selection(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources->get('survey', collect());
        $wifi_list = $type_data_sources->get('wifi', collect());
        $api_list = $type_data_sources->get('api', collect());
        $legacy_list = $type_data_sources->get('legacy', collect());

        $data_sources_list = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth(); // Por defecto: inicio del mes actual

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay(); // Por defecto: fin del día actual

        // Filtro de Data Source (Medios de captación)
        $selectedDataSourceIds = (array) $request->input('filter_events', []);
        $selectedDataSourceIds = array_filter($selectedDataSourceIds);

        // Consulta Principal
        $query = DB::table('input_fields as inf')
            ->join('data_source_register_details as dsrd', 'inf.id_field', '=', 'dsrd.id_field')
            ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
            ->where('inf.company_id', $company_id)
            ->where('inf.type', 'select') // <-- Solo campos de tipo select
            ->whereNotNull('dsrd.value')
            ->where('dsrd.value', '!=', '');

        // Filtro de Medios de Captación
        $query->when(!empty($selectedDataSourceIds), function ($q) use ($selectedDataSourceIds) {
            return $q->whereIn('dsr.data_source_id', $selectedDataSourceIds);
        });

        // Filtro de Fecha
        $query->whereBetween('dsr.created_at', [$startDate, $endDate]);

        $results = $query->select(
                'inf.id_field',
                'inf.label',
                'dsrd.value as answer_value',
                DB::raw('COUNT(dsrd.value) as answer_count')
            )
            ->groupBy('inf.id_field', 'inf.label', 'dsrd.value')
            ->orderBy('inf.label')
            ->orderBy('answer_count', 'desc')
            ->get();

        // Agrupar por pregunta, calcular %, agrupar "Otros"
        $groupedResults = $results->groupBy('id_field');

        $processedQuestionsData = $groupedResults->map(function ($questionAnswersCollection, $idField) {

            $totalGeneral = $questionAnswersCollection->sum('answer_count');
            if ($totalGeneral === 0) { return null; }

            $label = $questionAnswersCollection->first()->label ?? $idField;

            // Calcular porcentajes y agrupar "Otros"
            $thresholdPercentage = 0.5;
            $significantAnswers = [];
            $otherAnswersDetails = [];
            $othersTotalCount = 0;
            foreach ($questionAnswersCollection as $answerRow) {
                 $answerCount = (int)$answerRow->answer_count;
                 $percentage = ($totalGeneral > 0) ? (($answerCount / $totalGeneral) * 100) : 0;
                 $answerData = [ 'value' => $answerRow->answer_value, 'total' => $answerCount, 'percentage' => round($percentage, 2) ];
                 if ($percentage < $thresholdPercentage && $answerRow->answer_value !== 'Otros') {
                     $otherAnswersDetails[] = $answerData;
                     $othersTotalCount += $answerCount;
                 } else {
                     $significantAnswers[] = $answerData;
                 }
            }
            $finalAnswersList = $significantAnswers;
            if ($othersTotalCount > 0) {
                 $othersPercentage = ($totalGeneral > 0) ? round(($othersTotalCount / $totalGeneral) * 100, 2) : 0;
                 $finalAnswersList[] = [
                    'value' => 'Otros',
                    'total' => $othersTotalCount,
                    'percentage' => $othersPercentage,
                    'is_others' => true,
                    'details' => $otherAnswersDetails ];
            }
            $finalAnswersCollection = collect($finalAnswersList)->sortByDesc('total')->values();

            return [
                'id_field'             => $idField,
                'label'                => $label,
                'total_general'        => $totalGeneral,
                'answers'              => $finalAnswersCollection->all(),
            ];
        })->filter();

        $questionsData = $processedQuestionsData->sortBy('label')->values();

        if ($request->ajax()) {
            return response()->json([
                'questionsData' => $questionsData,
            ]);
        }

        return view('User.questions', compact(
            'company_data',
            'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'questionsData',
            'data_sources_list',
            'selectedDataSourceIds',
            'startDate',
            'endDate',
            'dateParams',
            'btnBack'
        ));
    }

    public function getDateQuestionsSelectionFilter(Request $request) {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources['survey'] ?? collect();
        $wifi_list = $type_data_sources['wifi'] ?? collect();
        $api_list = $type_data_sources['api'] ?? collect();
        $legacy_list = $type_data_sources['legacy'] ?? collect();

        $data_sources = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->get();

        $custom_fields_list = $data_sources->map(function ($data_source) {
            return [
                'id_source' => $data_source->id,
                'datasource' => $data_source->name,
                'custom_fields' => json_decode($data_source->custom_fields, true)
            ];
        });

        $inputs = DB::table('input_fields')->where('type', 'select')->pluck('id_field')->toArray();

        $rating_questions = $custom_fields_list->flatMap(function ($custom_field) use ($inputs) {
            return collect($custom_field['custom_fields'])
                ->filter(function ($field) use ($inputs) {
                    return in_array($field['id'], $inputs);
                })
                ->map(function ($field) use ($custom_field) {
                    return [
                        'id_datasource' => $custom_field['id_source'],
                        'datasource' => $custom_field['datasource'],
                        'id_field' => $field['id'],
                        'label' => $field['label'],
                    ];
                });
        })->values();

        $data_source_ids = $rating_questions->pluck('id_datasource')->unique();

        $registers = DB::table('data_source_registers')
            ->whereIn('data_source_id', $data_source_ids)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('id', 'data_source_id')
            ->get()
            ->groupBy('data_source_id')
            ->map(function ($group) {
                return $group->pluck('id')->toArray();
            });

        $info = $rating_questions->map(function ($question) use ($registers) {
            return array_merge($question, [
                'id_registers' => $registers[$question['id_datasource']] ?? []
            ]);
        });

        $field_ids = $info->pluck('id_field');

        $info_values = DB::table('data_source_register_details')
            ->whereIn('id_field', $field_ids)
            ->whereIn('data_source_register_id', $registers->flatten())
            ->select('id_field', 'value', 'data_source_register_id')
            ->get()
            ->groupBy('id_field')
            ->map(function ($details, $id_field) use ($info) {
                $values = $details->pluck('value');
                $total_values = $values->count();

                if ($total_values === 0) {
                    return null;
                }

                $values_count = $values->countBy();
                $percentage_sum = 0;
                $others = collect();

                $processed_values = $values_count->mapWithKeys(function ($count, $value) use ($total_values, &$percentage_sum, $others) {
                    $percentage = ($count / $total_values) * 100;

                    if ($percentage < 0.5) {
                        $others->put($value, [
                            'count' => $count,
                            'percentage' => number_format($percentage, 2)
                        ]);
                        return [];
                    }

                    $percentage_sum += $percentage;
                    return [$value => [
                        'count' => $count,
                        'percentage' => number_format($percentage, 2)
                    ]];
                });

                // Añadir "Otros" si hay valores agrupados
                if ($others->isNotEmpty()) {
                    $others_count = $others->sum('count');
                    $others_percentage = ($others_count / $total_values) * 100;
                    $processed_values['Otros'] = [
                        'count' => $others_count,
                        'percentage' => number_format($others_percentage, 2),
                        'details' => $others
                    ];

                    $percentage_sum += $others_percentage;
                }

                $question_info = $info->firstWhere('id_field', $id_field);

                return [
                    'id_datasource' => $question_info['id_datasource'],
                    'datasource' => $question_info['datasource'],
                    'id_field' => $id_field,
                    'label' => $question_info['label'],
                    'values' => $processed_values,
                    'total_values' => $total_values,
                    'percentage_sum' => number_format($percentage_sum, 2)
                ];
            })
            ->filter()
            ->values();

        return response()->json(['info_values' => $info_values]);
    }

    public function contactos(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources->get('survey', collect());
        $wifi_list = $type_data_sources->get('wifi', collect());
        $api_list = $type_data_sources->get('api', collect());
        $legacy_list = $type_data_sources->get('legacy', collect());

        $data_sources_list = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        // Filtro de Data Source (Medios de captación)
        $selectedDataSourceIds = array_filter((array) $request->input('filter_events', []));

        $rawContacts = collect();

        $query = DB::table('leads')
            ->join('branches', 'leads.company_id', '=', 'branches.company_id')
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
            ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->join('input_fields', function ($join) use ($company_id) {
                $join->on('data_source_register_details.id_field', '=', 'input_fields.id_field')
                        ->where('input_fields.company_id', '=', $company_id);
            })
            ->where('leads.company_id', $company_id);

        $query->whereBetween('leads.created_at', [$startDate, $endDate]); // Filtro por fecha

        $query->when(!empty($selectedDataSourceIds), function ($q) use ($selectedDataSourceIds) {
            return $q->whereIn('data_source_registers.data_source_id', $selectedDataSourceIds);
        });

        $rawContacts = $query->select(
            'leads.id as lead_id',
            'leads.email',
            'leads.created_at as lead_created_at',
            'branches.name as branch_name',
            'leads.name as lead_name',
            'leads.birthday',
            'leads.phone',
            'data_sources.name as survey_name',
            'data_sources.id as data_source_id', // ID del Data Source (encuesta, wifi, api, historico)
            'data_source_registers.created_at as survey_date', // Fecha del registro del Data Source
            'data_source_registers.id as survey_register_id',
            'input_fields.label as pregunta_label', // Pregunta
            'data_source_register_details.value as respuesta_value' // Respuesta
        )
        ->orderBy('leads.id')
        ->orderBy('data_source_registers.id')
        ->get();

        $contacts = [];
        if ($rawContacts->isNotEmpty()) {
            foreach ($rawContacts->groupBy('lead_id') as $leadId => $leadDetails) {
                $firstDetail = $leadDetails->first();
                $contactData = [
                    'lead_id' => $firstDetail->lead_id,
                    'email' => $firstDetail->email,
                    'created_date' => Carbon::parse($firstDetail->lead_created_at)->toDateString(),
                    'nombre' => $firstDetail->lead_name,
                    'branch' => $firstDetail->branch_name,
                    'birthday' => $firstDetail->birthday,
                    'phone' => $firstDetail->phone,
                    'encuestas' => []
                ];

                // Agrupar por survey_register_id para separar múltiples encuestas del mismo lead
                foreach ($leadDetails->groupBy('survey_register_id') as $surveyRegisterId => $surveyDetails) {
                    $firstSurveyDetail = $surveyDetails->first();
                    $preguntasRespuestas = $surveyDetails->map(function ($detail) {
                        return [
                            'label' => $detail->pregunta_label,
                            'answer' => $detail->respuesta_value
                        ];
                    })->values()->all();

                    $contactData['encuestas'][] = [
                        'survey_id' => $firstSurveyDetail->survey_register_id,
                        'survey_name' => $firstSurveyDetail->survey_name,
                        'survey_date' => Carbon::parse($firstSurveyDetail->survey_date)->toDateTimeString(),
                        'preguntas_respuestas' => $preguntasRespuestas
                    ];
                }
                $contacts[] = $contactData;
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'contacts' => $contacts,
                'startDate' => $startDate->toDateString(),
                'endDate' => $endDate->toDateString(),
                'selectedDataSourceIds' => $selectedDataSourceIds,
            ]);
        }

        return view('User.contactos', compact(
            'company_data',
            'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'contacts',
            'data_sources_list',
            'startDate', 'endDate',
            'selectedDataSourceIds',
            'dateParams',
            'btnBack'
        ));
    }

    public function compare(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $type_data_sources = DB::table('data_sources')
            ->select('id', 'name', 'type')
            ->where('company_id', $company_id)
            ->whereIn('type', ['survey', 'wifi', 'api', 'legacy'])
            ->get()
            ->groupBy('type');

        $surveys_list = $type_data_sources['survey'] ?? collect();
        $wifi_list = $type_data_sources['wifi'] ?? collect();
        $api_list = $type_data_sources['api'] ?? collect();
        $legacy_list = $type_data_sources['legacy'] ?? collect();

        $data_sources_list = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth(); // Por defecto: inicio del mes actual

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay(); // Por defecto: fin del día actual

        // Filtro de Data Source (Medios de captación)
        $selectedDataSourceIds = (array) $request->input('filter_events', []);
        $selectedDataSourceIds = array_filter($selectedDataSourceIds);

        // Campos de tipo 'rating'
        $ratingFieldsInfo = DB::table('input_fields')
            ->where('company_id', $company_id)
            ->where('type', 'rating')
            ->select('id_field', 'label')
            ->get()
            ->keyBy('id_field');

        // Si no hay campos 'rating', retornar vista con datos vacíos y datos para filtros
        if ($ratingFieldsInfo->isEmpty()) {
            return view('User.compare', [
                'comparisonData' => [], 'startDate' => $startDate, 'endDate' => $endDate,
                'data_sources_list' => $data_sources_list, 'selectedDataSourceIds' => $selectedDataSourceIds
                ]);
        }

        // Extraer los id_field de los campos 'rating' para usarlos en la siguiente consulta
        $ratingFieldIds = $ratingFieldsInfo->keys()->toArray();

        // Consulta principal para contar y sumar respuestas por pregunta (id_field) y por encuesta (data_source)
        $query = DB::table('data_source_register_details as dsrd')
            ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->whereIn('dsrd.id_field', $ratingFieldIds) // Filtrar solo por los campos 'rating'
            ->where('ds.company_id', $company_id);

        // Filtro de fecha
        $query->whereBetween('dsr.created_at', [$startDate, $endDate]);

        // Filtro de Data Source (Medios de captación)
        if (!empty($selectedDataSourceIds)) {
            $query->whereIn('dsr.data_source_id', $selectedDataSourceIds);
        }

        // Consulta después de aplicar filtros
        $results = $query->select(
            'dsrd.id_field', 'ds.id as data_source_id', 'ds.name as data_source_name',
            DB::raw('COUNT(dsrd.data_source_register_id) as total_responses'),
            DB::raw('SUM(dsrd.value) as sum_responses')
        )
        ->groupBy('dsrd.id_field', 'ds.id', 'ds.name')
        ->orderBy('dsrd.id_field')->orderBy('ds.name')
        ->get();

        $comparisonData = [];

        // Bucle para procesar cada resultado de la consulta y estructurarlo
        foreach ($results as $result) {
            // Obtener el objeto de información del campo si existe
            $fieldInfo = $ratingFieldsInfo->get($result->id_field);
            // Asignar el label si $fieldInfo existe, de lo contrario usar id_field
            $questionLabel = $fieldInfo ? $fieldInfo->label : $result->id_field;

            // Si es la primera vez que se procesa esta pregunta, inicializar su entrada en el array
            if (!isset($comparisonData[$questionLabel])) {
                $comparisonData[$questionLabel] = [
                    'id_field' => $result->id_field,
                    'surveys' => [],
                ];
            }

            // Calcular el promedio
            $totalResponses = $result->total_responses;
            $sumResponses = $result->sum_responses;
            $average = 0;
            if ($totalResponses > 0) {
                $average = is_numeric($sumResponses) ? ($sumResponses / $totalResponses) : 0;
            }

            // Agregar datos de la encuesta actual (nombre, conteo y promedio) a la pregunta correspondiente
            $comparisonData[$questionLabel]['surveys'][] = [
                'id' => $result->data_source_id,
                'name' => $result->data_source_name,
                'total_responses' => $totalResponses,
                'average' => round($average, 2),
            ];
        }

        if (request()->ajax()) {
            return response()->json([
                'comparisonData' => $comparisonData,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'data_sources_list' => $data_sources_list,
                'selectedDataSourceIds' => $selectedDataSourceIds
            ]);
        }

        return view('User.compare', compact(
            'company_data',
            'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'comparisonData',
            'startDate',
            'endDate',
            'data_sources_list',
            'selectedDataSourceIds',
            'dateParams',
            'btnBack'
        ));
    }

    public function data_collected(DataSource $datasource, Request $request) {
        $company_data = Company::where('id', $datasource->company_id)->get();

        $totalRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $startDate = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        $dataRecords = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->leftJoin('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->leftJoin('input_fields', 'data_source_register_details.id_field', '=', 'input_fields.id_field')
            ->where('data_source_registers.data_source_id', '=', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                'data_source_registers.id',
                'data_source_registers.created_at',
                'leads.name',
                'leads.email',
                'leads.phone',
                'leads.birthday',
                'data_source_register_details.data_source_register_id as detail_id',
                'data_source_register_details.id_field',
                'data_source_register_details.value as answer',
                'input_fields.label as question'
            )
            ->get()
            ->groupBy('id')
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'data' => (object)[
                        'id'         => $first->id,
                        'created_at' => $first->created_at,
                        'name'       => $first->name,
                        'email'      => $first->email,
                        'phone'      => $first->phone,
                        'birthday'      => $first->birthday
                    ],
                    'details' => $group->map(function ($item) {
                        return (object)[
                            'id'      => $item->detail_id,
                            'id_field'=> $item->id_field,
                            'question'   => $item->question,
                            'answer'   => $item->answer,
                        ];
                    })->filter(function ($item) {
                        return !is_null($item->question) && !is_null($item->answer);
                    })->values(),
                   'fields' => $group->filter(function ($item) {
                        return !is_null($item->question) &&
                            (is_numeric($item->answer) || is_string($item->answer));
                    })
                    ->pluck('answer', 'question')
                    ->toArray(),
                ];
            })
            ->values();

            $uniqueLabels = collect($dataRecords)
            ->flatMap(function ($lead) {
                return array_keys($lead['fields']);
            })
            ->unique()
            ->values();


        // Obtener número total de registros
        $selectedRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Calcula la cantidad de días en el periodo
        $days_in_period = $endDate->diffInDays($startDate);

        // Valores por defecto: agrupación diaria
        $type_graphic        = 'day';
        $tickOptions         = 'DD/MM/YYYY';
        $selectRawExpression = 'DATE(data_source_registers.created_at) as date, COUNT(*) as count';
        $groupByExpression   = DB::raw("DATE(data_source_registers.created_at)");

        // Si el periodo supera 61 días y hasta 360, agrupa por mes
        if ($days_in_period > 61 && $days_in_period <= 360) {
            $type_graphic        = 'month';
            $tickOptions         = 'MM/YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01') as date, COUNT(*) as count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01')");
        }

        // Si el periodo es mayor a 360 días, agrupa por año
        if ($days_in_period > 360) {
            $type_graphic        = 'year';
            $tickOptions         = 'YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-01-01') as date, COUNT(*) as count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-01-01')");
        }

        $graphic = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->selectRaw($selectRawExpression)
            ->groupBy($groupByExpression)
            ->orderBy('date', 'asc')
            ->get();

        $startDateSelected = date('d/m/Y', strtotime($startDate));
        $endDateSelected = date('d/m/Y', strtotime($endDate));

        if ($request->ajax()) {
            return response()->json([
                'dataRecords' => $dataRecords,
                'selectedRecords' => $selectedRecords,
                'graphic' => $graphic,
                'type_graphic' => $type_graphic,
                'tickOptions'  => $tickOptions,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'uniqueLabels' => $uniqueLabels
            ]);
        }

        return view('User.data_collected', compact('datasource', 'company_data', 'totalRecords', 'dataRecords', 'selectedRecords', 'graphic', 'type_graphic','tickOptions', 'startDateSelected', 'endDateSelected', 'uniqueLabels'));
    }

    public function evaluation_questions(DataSource $datasource, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $datasource->company_id)->get();

        $inputs = DB::table('input_fields')
            ->where('type', 'rating')
            ->pluck('id_field')
            ->toArray();

        $totalRecords = DB::table('leads')
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereIn('data_source_register_details.id_field', $inputs)
            ->whereRaw("TRIM(data_source_register_details.value) REGEXP '^[0-9]{1,2}$'")
            ->whereRaw("CAST(TRIM(data_source_register_details.value) AS UNSIGNED) > 0")
            ->distinct('leads.id')
            ->count('leads.id');

        $startDate = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        $dataRecords = DB::table('leads')
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->join('input_fields', 'data_source_register_details.id_field', '=', 'input_fields.id_field')
            ->where('data_source_registers.data_source_id', '=', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->where('input_fields.type', 'rating')
            ->whereRaw("TRIM(data_source_register_details.value) REGEXP '^[0-9]{1,2}$'")
            ->whereRaw("CAST(TRIM(data_source_register_details.value) AS UNSIGNED) > 0")
            ->select(
                'leads.id',
                'leads.name',
                'leads.email',
                'data_source_registers.created_at',
                'input_fields.label',
                'data_source_register_details.value'
            )
            ->get()
            ->groupBy('id')
            ->map(function ($lead) {
                return [
                    'name' => $lead->first()->name,
                    'email' => $lead->first()->email,
                    'created_at' => \Carbon\Carbon::parse($lead->first()->created_at)->format('d/m/Y'),
                    'fields' => $lead->pluck('value', 'label')->filter(function ($value) {
                        return is_numeric($value)
                            && (int)$value == $value
                            && strlen((string)$value) <= 2;
                    })->toArray()
                ];
            });

        $uniqueLabels = collect($dataRecords)
            ->flatMap(function ($lead) {
                return array_keys($lead['fields']);
            })
            ->unique()
            ->values();

        $selectedRecords = $dataRecords->count();

        $data_sources = DB::table('data_sources')
            ->where('company_id', $company_id)
            ->where('id', $datasource->id)
            ->get();

        $custom_fields_list = $data_sources->map(function ($data_source) {
            return [
                'id_source' => $data_source->id,
                'datasource' => $data_source->name,
                'custom_fields' => json_decode($data_source->custom_fields, true)
            ];
        });

        // Obtener los campos de tipo 'rating'
        $inputs = DB::table('input_fields')
        ->where('type', 'rating')
        ->pluck('id_field')
        ->toArray();

        $rating_questions = $custom_fields_list->flatMap(function ($custom_field) use ($inputs, $startDate, $endDate, $datasource) {
            return collect($custom_field['custom_fields'])
                ->filter(function ($field) use ($inputs) {
                    return in_array($field['id'], $inputs);
                })
                ->map(function ($field) use ($custom_field, $startDate, $endDate, $datasource) {
                    // Todos los registros (general)
                    $allValues = DB::table('data_source_register_details as dsrd')
                        ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
                        ->where('dsrd.id_field', $field['id'])
                        ->where('dsr.data_source_id', $datasource->id)
                        ->whereRaw("TRIM(dsrd.value) REGEXP '^[0-9]{1,2}$'")
                        ->whereRaw("CAST(TRIM(dsrd.value) AS UNSIGNED) > 0")
                        ->select('dsrd.value', 'dsr.created_at')
                        ->get();

                    // Registros del período seleccionado
                    $currentPeriodValues = $allValues->filter(function($item) use ($startDate, $endDate) {
                        $date = Carbon::parse($item->created_at);
                        return $date->between($startDate, $endDate);
                    });

                    // Cálculos
                    $sumGeneral = $allValues->sum('value');
                    $countGeneral = $allValues->count();

                    $sumNow = $currentPeriodValues->sum('value');
                    $countNow = $currentPeriodValues->count();

                    return [
                        'id_datasource' => $custom_field['id_source'],
                        'datasource' => $custom_field['datasource'],
                        'id_field' => $field['id'],
                        'label' => $field['label'],
                        'average_gral' => $countGeneral > 0
                            ? round($sumGeneral / $countGeneral, 2)
                            : 0,
                        'average_now' => $countNow > 0
                            ? round($sumNow / $countNow, 2)
                            : 0,
                        'total_gral' => $countGeneral,
                        'total_now' => $countNow
                    ];
                });
        })->values();

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if(request()->ajax()) {
            return response()->json([
                'dataRecords' => $dataRecords,
                'rating_questions' => $rating_questions,
                'selectedRecords' => $selectedRecords,
                'uniqueLabels' => $uniqueLabels,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected
            ]);
        }

        return view('User.evaluation_questions', compact('datasource', 'company_data', 'rating_questions','totalRecords','selectedRecords','startDateSelected','endDateSelected','dataRecords','uniqueLabels'));
    }

    public function selection_questions(Company $company, DataSource $datasource, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;
        $company_data = Company::where('id', $company_id)->get();

        $inputFieldsDetails = DB::table('input_fields')
            ->where('company_id', $company_id)
            ->whereIn('type', ['select', 'boolean'])
            ->select('id_field', 'label', 'options')
            ->get()
            ->keyBy('id_field');

        // Contar TODOS los registros de datos para esta fuente
        $overallTotalRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $relevantFieldIdsFromCustom = [];
        if (!empty($datasource->custom_fields)) {
            try {
                $decodedCustomFields = json_decode($datasource->custom_fields, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($decodedCustomFields)) {
                    $relevantFieldIdsFromCustom = collect($decodedCustomFields)->pluck('id')->filter()->unique()->toArray();
                }
            } catch (\JsonException $e) {
                Log::error("Error parsing custom_fields JSON for DataSource ID {$datasource->id}: " . $e->getMessage());
            }
        }

        $selection_questions_data = collect();

        foreach ($relevantFieldIdsFromCustom as $idField) {
            if (!$inputFieldsDetails->has($idField)) {
                continue;
            }

            $questionDetails = $inputFieldsDetails->get($idField);
            $fieldType = DB::table('input_fields')
                ->where('id_field', $idField)
                ->where('company_id', $company_id)
                ->value('type');

            // Total de registros históricos para esta pregunta (todos los registros que DEBERÍAN tener respuesta)
            $totalHistoricalForQuestion = DB::table('data_source_registers')
                ->where('data_source_id', $datasource->id)
                ->count();

            // Obtener todos los valores únicos de las respuestas de la BD
            $allValuesQuery = DB::table('data_source_register_details')
                ->join('data_source_registers', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
                ->where('data_source_registers.data_source_id', $datasource->id)
                ->where('data_source_register_details.id_field', $idField)
                ->distinct();

            // Para campos boolean, no filtrar valores nulos/vacíos
            if ($fieldType !== 'boolean') {
                $allValuesQuery = $allValuesQuery->whereNotNull('data_source_register_details.value')
                    ->where('data_source_register_details.value', '!=', '');
            }

            $allValuesFromDb = $allValuesQuery->pluck('data_source_register_details.value')->toArray();

            // Inicializar conteos con los valores encontrados
            $final_value_counts = array_fill_keys($allValuesFromDb, 0);

            // Obtener conteos filtrados por fecha
            if ($fieldType === 'boolean') {
                // Para booleanos, contar explícitamente nulos/vacíos y valores
                $countNullOrEmpty = DB::table('data_source_register_details')
                    ->join('data_source_registers', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
                    ->where('data_source_registers.data_source_id', $datasource->id)
                    ->where('data_source_register_details.id_field', $idField)
                    ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
                    ->where(function($query) {
                        $query->whereNull('data_source_register_details.value')
                            ->orWhere('data_source_register_details.value', '');
                    })
                    ->count();

                $value_counts_query_result = DB::table('data_source_register_details')
                    ->join('data_source_registers', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
                    ->where('data_source_registers.data_source_id', $datasource->id)
                    ->where('data_source_register_details.id_field', $idField)
                    ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
                    ->whereNotNull('data_source_register_details.value')
                    ->where('data_source_register_details.value', '!=', '')
                    ->select('data_source_register_details.value', DB::raw('count(*) as count'))
                    ->groupBy('data_source_register_details.value')
                    ->pluck('count', 'value');

                if ($countNullOrEmpty > 0) {
                    $value_counts_query_result['0'] = $countNullOrEmpty;
                }
            } else {
                $value_counts_query_result = DB::table('data_source_register_details')
                    ->join('data_source_registers', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
                    ->where('data_source_registers.data_source_id', $datasource->id)
                    ->where('data_source_register_details.id_field', $idField)
                    ->whereIn('data_source_register_details.value', $allValuesFromDb)
                    ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
                    ->select('data_source_register_details.value', DB::raw('count(*) as count'))
                    ->groupBy('data_source_register_details.value')
                    ->pluck('count', 'value');
            }

            foreach ($value_counts_query_result as $value => $count) {
                if (isset($final_value_counts[$value])) {
                    $final_value_counts[$value] = $count;
                }
            }

            // Transformar valores booleanos para visualización
            if ($fieldType === 'boolean') {
                $final_value_counts = $this->transformBooleanValues($final_value_counts);
            }

            $selectedRecordsForThisQuestion = array_sum($final_value_counts);

            // Contar registros SIN respuesta para este campo en el período seleccionado
            $recordsWithoutResponseForThisQuestion = DB::table('data_source_registers')
                ->where('data_source_id', $datasource->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotIn('id', function($query) use ($idField) {
                    $query->select('data_source_register_id')
                        ->from('data_source_register_details')
                        ->where('id_field', $idField)
                        ->where(function($subQuery) {
                            $subQuery->whereNotNull('value')
                                ->where('value', '!=', '');
                        });
                })
                ->count();

            // Agregar entrada "Sin respuesta" a los conteos
            $final_value_counts['Sin respuesta'] = $recordsWithoutResponseForThisQuestion;

            $selection_questions_data->push([
                'id_datasource' => $datasource->id,
                'datasource' => $datasource->name,
                'id_field' => $idField,
                'label' => $questionDetails->label,
                'value_counts' => $final_value_counts,
                'total_historical_for_question' => $totalHistoricalForQuestion,
                'selected_records_for_question' => $selectedRecordsForThisQuestion + $recordsWithoutResponseForThisQuestion,
                'records_without_response' => $recordsWithoutResponseForThisQuestion,
                'field_type' => $fieldType,
            ]);
        }

        $overallSelectedRecords = $selection_questions_data->sum('selected_records_for_question');
        $overallRecordsWithoutResponse = $selection_questions_data->sum('records_without_response');

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if ($request->ajax()) {
            return response()->json([
                'dataRecords' => $selection_questions_data,
                'overallTotalRecords' => $overallTotalRecords,
                'overallSelectedRecords' => $overallSelectedRecords + $overallRecordsWithoutResponse,
                'overallRecordsWithoutResponse' => $overallRecordsWithoutResponse,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
            ]);
        }

        return view('User.selection_questions', compact(
            'datasource',
            'company_data',
            'company',
            'selection_questions_data',
            'overallTotalRecords',
            'overallSelectedRecords',
            'overallRecordsWithoutResponse',
            'startDateSelected',
            'endDateSelected'
        ));
    }

    private function transformBooleanValues($valueCounts) {
        $transformedCounts = [];

        foreach ($valueCounts as $value => $count) {
            if ($value === '0' || $value === 0 || $value === 'false' || $value === '' || $value === null) {
                $label = 'No';
            } elseif ($value === '1' || $value === 1 || $value === 'true') {
                $label = 'Sí';
            } else {
                $label = $value;
            }

            // Combinar conteos si ya existe la etiqueta
            if (isset($transformedCounts[$label])) {
                $transformedCounts[$label] += $count;
            } else {
                $transformedCounts[$label] = $count;
            }
        }

        return $transformedCounts;
    }

    public function comments(Company $company, DataSource $datasource, Request $request){
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$datasource->company_id)->get();

        $start_date = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $end_date = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        $commentsQuery = DB::table('data_source_register_details')
            ->join('data_source_registers', 'data_source_register_details.data_source_register_id', '=', 'data_source_registers.id')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$start_date, $end_date])
            ->whereIn('data_source_register_details.id_field', function($query) {
                $query->select('id_field')
                    ->from('input_fields')
                    ->where('type', 'text')
                    ->where(function($q) {
                        $q->where('id_field', 'like', '%comment%')
                            ->orWhere('id_field', 'like', '%comments%')
                            ->orWhere('id_field', 'like', '%comentario%')
                            ->orWhere('id_field', 'like', '%comentarios%');
                    });
            })
            ->select([
                'leads.name as name',
                'leads.email as email',
                'data_source_register_details.value as comment',
                'data_source_registers.created_at as created_at'
            ]);

        // Top palabras
        $allCommentsText = $commentsQuery->clone()->pluck('comment')->implode(' ');

        $stopWords = [
            ' A ', ' ANTE ', ' QUE ', ' BAJO ', ' CABE ', ' CON ', ' CONTRA ', ' DE ', ' DESDE ', ' EN ',
            ' ENTRE ', ' HACIA ', ' HASTA ', ' PARA ', ' POR ', ' SEGÚN ', ' SIN ', ' SO ', ' SOBRE ', ' TRAS ',
            ' MI ', ' MIS ', ' TU ', ' SOY ', ' UNA ', ' TODO ', ' MUY ', ' COMO ', ' TUS ', ' SU ', ' LOS ',
            ' SUS ', ' ES ', ' ME ', ' O ', ' LO ', ' LA ', ' EL ', ' E ', ' I ', ' U ', ' Y ', ' N ', ' NI ',
            ' TANTO ', ' NI SIQUIERA ', ' TAMBIÉN ', ' HAY ', ' SINO ', ' PORQUE ', ' YA QUE ', ' COMO ',
            ' ENTONCES ', ' LUEGO ', ' ASÍ QUE ', ' PUES ', ' POR ESO ', ' ASÍ COMO ', ' TAL COMO ', ' SEGÚN ',
            ' COMO SI ', ' SIN QUE ', ' APENAS ', ' CUANDO ', ' HASTA QUE ', ' '
        ];

        $processedText = strtoupper($allCommentsText);
        $processedText = str_replace($stopWords, ' ', $processedText);
        $processedText = preg_replace('/\s+/', ' ', trim($processedText));

        $words = str_word_count($processedText, 1, 'àáéèíìóòúùñÀÁÉÈÍÌÓÒÚÙÑ');
        $wordCounts = array_count_values($words);
        arsort($wordCounts);

        $cloud_words = [];
        $total_words = 0;
        $count = 0;

        foreach ($wordCounts as $word => $total) {
            if (strlen($word) > 2 && $total > 1 && $count < 10) {
                $cloud_words[] = ['palabra' => $word, 'total' => $total];
                $total_words += $total;
                $count++;
            }
        }

        $totalRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $comments = $commentsQuery->get();

        $startDateSelected = $start_date->format('d/m/Y');
        $endDateSelected = $end_date->format('d/m/Y');

        if(request()->ajax()) {
            return response()->json([
                'comments' => $comments,
                'cloud_words' => $cloud_words,
                'total_words' => $total_words,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'totalRecords' => $totalRecords
            ]);
        }

        return view('User.comments', compact(
            'datasource',
            'company_data',
            'totalRecords',
            'comments',
            'startDateSelected',
            'endDateSelected',
            'cloud_words',
            'total_words'
        ));
    }

    // Email campaigns, beta, automatic
     public function email_campaigns(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $company_id)->get();

        $surveys_list = DataSource::where('company_id', $company_id)
            ->where('type', 'survey')
            ->get();

        $wifi_list = DataSource::where('company_id', $company_id)
            ->where('type', 'wifi')
            ->get();

        $api_list = DataSource::where('company_id', $company_id)
            ->where('type', 'api')
            ->get();

        $legacy_list = DataSource::where('company_id', $company_id)
            ->where('type', 'legacy')
            ->get();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $email_campaigns_data = DB::table('email_campaign_manual as ecm')
            ->join('companies as c', 'ecm.company_id', '=', 'c.id')
            ->join('email_campaigns as ec', 'ecm.email_campaign_id', '=', 'ec.id')
            ->where('ecm.company_id', $company_id)
            ->whereBetween('ecm.date', [$startDate, $endDate])
            ->select(
                'ecm.id as campaign_id',
                'ecm.date as date',
                'ec.name as name',
                'ecm.sent as sends_count',
                'ecm.delivered as delivered_count',
                'ecm.bounced as failed_count',
                'ecm.unique_opens as opens_count',
                'ecm.unique_clicks as clicks_count',
                'ecm.unsubscribed as unsubscribes_count'
            )
            ->orderBy('ecm.created_at', 'desc')
            ->get();

        $email_campaigns_data->transform(function ($campaign) {
            // Open Rate (OR) = (Abiertos / Entregados) * 100
            $campaign->or_rate = ($campaign->delivered_count > 0)
                ? round(($campaign->opens_count / $campaign->delivered_count) * 100)
                : 0;

            // Click-Through Rate (CTR) = (Clics / Entregados) * 100
            $campaign->ctr_rate = ($campaign->delivered_count > 0)
                ? round(($campaign->clicks_count / $campaign->delivered_count) * 100)
                : 0;

            // Click-to-Open Rate (CTO) = (Clics / Abiertos) * 100
            $campaign->cto_rate = ($campaign->opens_count > 0)
                ? round(($campaign->clicks_count / $campaign->opens_count) * 100)
                : 0;

            return $campaign;
        });

        $total_counts = (object)[
            'total_sends_count'      => $email_campaigns_data->sum('sends_count'),
            'total_delivered_count'  => $email_campaigns_data->sum('delivered_count'),
            'total_failed_count'     => $email_campaigns_data->sum('failed_count'),
            'total_opens_count'      => $email_campaigns_data->sum('opens_count'),
            'total_clicks_count'     => $email_campaigns_data->sum('clicks_count'),
            'total_unsubscribes_count' => $email_campaigns_data->sum('unsubscribes_count'),
        ];

        // Ratios totales
        $total_counts->total_or_rate = ($total_counts->total_delivered_count > 0)
            ? round(($total_counts->total_opens_count / $total_counts->total_delivered_count) * 100) : 0;
        $total_counts->total_ctr_rate = ($total_counts->total_delivered_count > 0)
            ? round(($total_counts->total_clicks_count / $total_counts->total_delivered_count) * 100) : 0;
        $total_counts->total_cto_rate = ($total_counts->total_opens_count > 0)
            ? round(($total_counts->total_clicks_count / $total_counts->total_opens_count) * 100) : 0;

        $graphicBarData = DB::table('email_campaign_manual')
        ->where('company_id', $company_id)
        ->whereBetween('date', [$startDate, $endDate])
        ->select(
            DB::raw("DATE_FORMAT(date, '%Y-%m') as month"),
            DB::raw("SUM(sent) as sends_count"),
            DB::raw("SUM(delivered) as delivered_count"),
            DB::raw("SUM(unique_opens) as opens_count"),
            DB::raw("SUM(unique_clicks) as clicks_count")
        )
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'email_campaigns_data' => $email_campaigns_data,
                'total_counts'         => $total_counts,
                'graphicBarData'       => $graphicBarData,
                'startDate'            => $startDate->format('d/m/Y'),
                'endDate'              => $endDate->format('d/m/Y'),
            ]);
        } else {
            $company_data = Company::where('id', $company_id)->get();
            $surveys_list = DataSource::where('company_id', $company_id)->where('type', 'survey')->get();
            $wifi_list = DataSource::where('company_id', $company_id)->where('type', 'wifi')->get();
            $api_list = DataSource::where('company_id', '==', $company_id)->where('type', 'api')->get();
            $legacy_list = DataSource::where('company_id', '==', $company_id)->where('type', 'legacy')->get();
            $dateParams = $request->only(['start_date', 'end_date']);
            $btnBack = true;

            return view('User.email_campaigns', compact(
                'company_data', 'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
                'email_campaigns_data', 'total_counts', 'graphicBarData', 'startDate',
                'endDate', 'dateParams', 'btnBack'
            ));
        }
    }

    public function email_campaigns_beta(){
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$company_id)->get();

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        return view('User.email_campaigns_beta',compact('company_data','surveys_list','wifi_list','api_list','legacy_list'));
    }

    public function automatic(Request $request, AutomaticReportService $reportService) {
        $company_id = Auth::user()->company_id;
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();

        $filters = [
            'company_id'            => $company_id,
            'startDate'             => $startDate,
            'endDate'               => $endDate,
            'selected_campaign_ids' => $request->input('filter_events', [])
        ];

        $reportData = $reportService->generateReport($filters);

        if ($request->wantsJson()) {
            return response()->json($reportData);
        }

        else {
            $company_data = Company::where('id', $filters['company_id'])->get();
            $surveys_list = DataSource::where('company_id', $filters['company_id'])->where('type', 'survey')->get();
            $wifi_list    = DataSource::where('company_id', $filters['company_id'])->where('type', 'wifi')->get();
            $api_list     = DataSource::where('company_id', $filters['company_id'])->where('type', 'api')->get();
            $legacy_list  = DataSource::where('company_id', $filters['company_id'])->where('type', 'legacy')->get();
            $triggers     = $reportService->getAvailableTriggers($filters['company_id']);

            $dateParams    = $request->only(['start_date', 'end_date']);
            $title_periodo = $filters['startDate']->format('d/m/Y') . ' - ' . $filters['endDate']->format('d/m/Y');
            $btnBack       = true;

            $requestInput  = $request->input();

            extract($reportData);

            return view('User.automatic', compact(
                'company_data', 'surveys_list', 'wifi_list', 'api_list', 'legacy_list', 'dateParams',
                'btnBack', 'title_periodo', 'triggers', 'startDate', 'endDate',
                'data_tables', 'line_day_graphic', 'results', 'devices_opened',
                'clicks_table', 'summary', 'recent_opens',
                'request'
            ));
        }
    }

    public function automatic_details(Request $request, AutomaticReportService $reportService, $id) {

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        $btnBack = true;
        $user = Auth::user();
        $company_id = $user->company_id;

        $surveys_list = DataSource::where('company_id', $company_id)->where('type', 'survey')->get();
        $wifi_list = DataSource::where('company_id', $company_id)->where('type', 'wifi')->get();
        $api_list = DataSource::where('company_id', $company_id)->where('type', 'api')->get();
        $legacy_list = DataSource::where('company_id', $company_id)->where('type', 'legacy')->get();
        $company_data = Company::where('id', $company_id)->get();

        $campaign = EmailCampaign::findOrFail($id);

        $tables = $reportService->getCampaignDetailReport($id, $startDate, $endDate);

        $last_day = null;
        if (!empty($tables['delivered']['recipients'])) {
            $last_delivered_record = last($tables['delivered']['recipients']);
            $last_day = $last_delivered_record['created'] ?? null;
        }

        return view('User.automatic_details', [
            'company_data' => $company_data,
            'surveys_list' => $surveys_list,
            'wifi_list' => $wifi_list,
            'api_list' => $api_list,
            'legacy_list' => $legacy_list,
            'dateParams' => $request->only(['start_date', 'end_date']),
            'btnBack' => $btnBack,
            'campaign' => $campaign,
            'tables' => $tables,
            'last_day' => $last_day,
            'title_periodo' => $campaign->name,
            'request' => $request->input()
        ]);
    }

    public function wifi(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $company_id)->get();

        $surveys_list = DataSource::where('company_id', $company_id)
            ->where('type', 'survey')
            ->get();

        $wifi_list = DataSource::where('company_id', $company_id)
            ->where('type', 'wifi')
            ->get();

        $api_list = DataSource::where('company_id', $company_id)
            ->where('type', 'api')
            ->get();

        $legacy_list = DataSource::where('company_id', $company_id)
            ->where('type', 'legacy')
            ->get();

        $startDate = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        // Calculo de cantidad de días en el periodo
        $days_in_period = $endDate->diffInDays($startDate);

        // Valores por defecto: agrupación diaria
        $type_graphic        = 'day';
        $tickOptions         = 'DD/MM/YYYY';
        $selectRawExpression = 'DATE(data_source_registers.created_at) as date, COUNT(data_source_registers.id) as register_count';
        $groupByExpression   = DB::raw("DATE(data_source_registers.created_at)");

        // Si el periodo supera 61 días y hasta 360, agrupa por mes
        if ($days_in_period > 61 && $days_in_period <= 360) {
            $type_graphic        = 'month';
            $tickOptions         = 'MM/YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01') as date, COUNT(data_source_registers.id) as register_count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01')");
        }

        // Si el periodo es mayor a 360 días, agrupa por año
        if ($days_in_period > 360) {
            $type_graphic        = 'year';
            $tickOptions         = 'YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-01-01') as date, COUNT(data_source_registers.id) as register_count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-01-01')");
        }

        // Gráfica Interacciones
        $wifi_data_graph = DB::table('data_sources')
            ->join('data_source_registers', 'data_sources.id', '=', 'data_source_registers.data_source_id')
            ->select(DB::raw($selectRawExpression))
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->where('data_sources.company_id', $company_id)
            ->where('data_sources.type', 'wifi')
            ->groupBy($groupByExpression)
            ->orderBy('date', 'asc')
            ->get();

        $wifi_data_table = DB::table('data_sources')
            ->join('data_source_registers', 'data_sources.id', '=', 'data_source_registers.data_source_id')
            ->select('data_sources.name', DB::raw('COUNT(data_source_registers.id) as register_count'))
            ->where('data_sources.company_id', $company_id)
            ->where('data_sources.type', 'wifi')
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->groupBy('data_sources.name')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'wifi_data_graph' => $wifi_data_graph,
                'wifi_data_table' => $wifi_data_table,
                'type_graphic'      => $type_graphic,
                'tickOptions'       => $tickOptions,
            ]);
        }

        return view('User.marketingWifi', compact(
            'company_data', 'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'wifi_data_table', 'wifi_data_graph', 'type_graphic', 'tickOptions','dateParams','btnBack'
        ));
    }

    public function surveys(Request $request) {
        $dateParams = [];
        if ($request->has('start_date') && $request->has('end_date')) {
            $dateParams = $request->only(['start_date', 'end_date']);
        }

        $btnBack = true;

        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $company_id)->get();

        $surveys_list = DataSource::where('company_id', $company_id)
            ->where('type', 'survey')
            ->get();

        $wifi_list = DataSource::where('company_id', $company_id)
            ->where('type', 'wifi')
            ->get();

        $api_list = DataSource::where('company_id', $company_id)
            ->where('type', 'api')
            ->get();

        $legacy_list = DataSource::where('company_id', $company_id)
            ->where('type', 'legacy')
            ->get();

        $startDate = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        // Calcula la cantidad de días en el periodo
        $days_in_period = $endDate->diffInDays($startDate);

        // Valores por defecto: agrupación diaria
        $type_graphic        = 'day';
        $tickOptions         = 'DD/MM/YYYY';
        $selectRawExpression = 'DATE(data_source_registers.created_at) as date, COUNT(data_source_registers.id) as register_count';
        $groupByExpression   = DB::raw("DATE(data_source_registers.created_at)");

        // Si el periodo supera 61 días y hasta 360, agrupa por mes
        if ($days_in_period > 61 && $days_in_period <= 360) {
            $type_graphic        = 'month';
            $tickOptions         = 'MM/YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01') as date, COUNT(data_source_registers.id) as register_count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-%m-01')");
        }

        // Si el periodo es mayor a 360 días, agrupa por año
        if ($days_in_period > 360) {
            $type_graphic        = 'year';
            $tickOptions         = 'YYYY';
            $selectRawExpression = "DATE_FORMAT(data_source_registers.created_at, '%Y-01-01') as date, COUNT(data_source_registers.id) as register_count";
            $groupByExpression   = DB::raw("DATE_FORMAT(data_source_registers.created_at, '%Y-01-01')");
        }

        // Gráfica Interacciones
        $survey_data_graph = DB::table('data_sources')
            ->join('data_source_registers', 'data_sources.id', '=', 'data_source_registers.data_source_id')
            ->select(DB::raw($selectRawExpression))
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->where('data_sources.company_id', $company_id)
            ->where('data_sources.type', 'survey')
            ->groupBy($groupByExpression)
            ->orderBy('date', 'asc')
            ->get();

        $survey_data_table = DB::table('data_sources')
            ->join('data_source_registers', 'data_sources.id', '=', 'data_source_registers.data_source_id')
            ->select('data_sources.name', DB::raw('COUNT(data_source_registers.id) as register_count'))
            ->where('data_sources.company_id', $company_id)
            ->where('data_sources.type', 'survey')
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->groupBy('data_sources.name')
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'survey_data_graph' => $survey_data_graph,
                'survey_data_table' => $survey_data_table,
                'type_graphic'      => $type_graphic,
                'tickOptions'       => $tickOptions,
            ]);
        }

        return view('User.surveysMarketing', compact(
            'company_data', 'surveys_list', 'wifi_list', 'api_list', 'legacy_list',
            'survey_data_table', 'survey_data_graph', 'type_graphic', 'tickOptions','dateParams','btnBack'
        ));
    }

    public function facebook() {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$company_id)->get();

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        return view('User.facebook',compact('company_data','surveys_list','wifi_list','api_list','legacy_list'));
    }

    public function frecuency(Company $company, DataSource $datasource, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $datasource->company_id)->get();

        $startDate = request()->input('start_date')
            ? Carbon::parse(request('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = request()->input('end_date')
            ? Carbon::parse(request('end_date'))->endOfDay()
            : Carbon::now();

        $totalRecords = DB::table('leads')
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->where('leads.company_id', $company_id)
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->distinct()
            ->count('leads.id');

        $user_data = DB::table('leads')
            ->select(
                'leads.id as lead_id',
                'leads.email',
                'leads.name',
                'leads.birthday',
                'data_sources.name as survey_name',
                'input_fields.label as question',
                'data_source_register_details.value as answer',
                'data_source_registers.created_at as survey_date',
                'data_source_registers.id as survey_id'
            )
            ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
            ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
            ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
            ->join('input_fields', function ($join) {
                $join->on('data_source_register_details.id_field', '=', 'input_fields.id_field')
                    ->on('input_fields.company_id', '=', 'leads.company_id');
            })
            ->where('leads.company_id', $company_id)
            ->where('data_source_registers.data_source_id', $datasource->id);


        if ($startDate && $endDate) {
            $user_data->whereBetween('data_source_registers.created_at', [$startDate, $endDate]);
        }

        $user_data = $user_data->get();

        $grouped_user_data = $user_data->groupBy('lead_id')->map(function ($user_surveys) {
            $first_survey = $user_surveys->first();
            return [
                'name' => $first_survey->name,
                'email' => $first_survey->email,
                'birthday' => $first_survey->birthday,
                'total_visits' => $user_surveys->groupBy('survey_date')->count(),
                'surveys' => $user_surveys->groupBy('survey_date')->map(function ($survey) {
                    return [
                        'survey_name' => $survey->first()->survey_name,
                        'survey_id' => $survey->first()->survey_id,
                        'date' => $survey->first()->survey_date,
                        'questions' => $survey->map(function ($question) {
                            return [
                                'label' => $question->question,
                                'answer' => $question->answer
                            ];
                        })->all()
                    ];
                })->values()->all()
            ];
        })->values();

        $selectedRecords = $grouped_user_data->count();

        // Frecuencia de visita
        $leads_frequency = DB::table(function($query) use ($company_id, $datasource, $startDate, $endDate) {
            $query->from('leads')
                ->join('data_source_registers', 'leads.id', '=', 'data_source_registers.lead_id')
                ->join('data_sources', 'data_source_registers.data_source_id', '=', 'data_sources.id')
                ->join('data_source_register_details', 'data_source_registers.id', '=', 'data_source_register_details.data_source_register_id')
                ->select('leads.email', DB::raw('COUNT(DISTINCT data_source_registers.id) as visit_count'))
                ->where('leads.company_id', $company_id)
                ->where('data_source_registers.data_source_id', $datasource->id);


            if ($startDate && $endDate) {
                $query->whereBetween('data_source_registers.created_at', [$startDate, $endDate]);
            }

            $query->groupBy('leads.email');
        }, 'user_visits')
        ->select([
            DB::raw('COUNT(*) as contacts'),
            DB::raw('CASE WHEN visit_count <= 10 THEN visit_count ELSE 11 END as visits')
        ])
        ->groupBy('visits')
        ->orderBy('visits', 'desc')
        ->get();

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if ($request->ajax()) {

            return response()->json([
                'user_data' => $grouped_user_data,
                'leads_frequency' => $leads_frequency,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'selectedRecords' => $selectedRecords
            ]);
        } else {

            return view('User.frecuency', compact(
                'company_data',
                'datasource',
                'leads_frequency',
                'grouped_user_data',
                'totalRecords',
                'startDateSelected',
                'endDateSelected',
                'selectedRecords'
            ));
        }
    }

    public function yearly(DataSource $datasource, Company $company, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id', $company_id)->get();

        // Fechas
        Carbon::setLocale('es');
        $now = Carbon::now()->startOfMonth();

        $dateBase = Carbon::now()->startOfMonth();

        // Obtener el primer y último día del mes del año actual
        $firstDayOfMonthYearCurrent = $dateBase->copy()->startOfMonth()->toDateString();
        $lastDayOfMonthYearCurrent = $dateBase->copy()->endOfMonth()->toDateString();

        // Obtener el primer y último día del mes pasado del año actual
        $firstDayOfMonthPastYearCurrent = $dateBase->copy()->subMonth()->startOfMonth()->toDateString();
        $lastDayOfMonthPastYearCurrent = $dateBase->copy()->subMonth()->endOfMonth()->toDateString();

        // Obtener el primer y último día del mes del año anterior
        $firstDayOfLastYearPast = $dateBase->copy()->subYear()->startOfMonth()->toDateString();
        $lastDayOfLastYearPast = $dateBase->copy()->subYear()->endOfMonth()->toDateString();

        // Obtener el primer y último día del mes pasado del año anterior
        $firstDayOfMonthLastYearPast = $dateBase->copy()->subYear()->subMonth()->startOfMonth()->toDateString();
        $lastDayOfMonthLastYearPast = $dateBase->copy()->subYear()->subMonth()->endOfMonth()->toDateString();

        // Obtener el año actual y pasado formateado
        $lastYear = ucfirst($now->copy()->subYear()->startOfYear()->translatedFormat('Y'));
        $currentYear = ucfirst($now->translatedFormat('Y'));

        // Fechas formateadas
        $currentMonthFormatted = ucfirst($now->translatedFormat('F'));
        $previousMonthFormatted = ucfirst($now->copy()->subMonth()->translatedFormat('F'));

        $currentMonthNumber = $now->month;
        $previousMonthNumber = $now->subMonth()->month;


        $leads_total = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $leads_firts = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$firstDayOfMonthYearCurrent, $lastDayOfMonthYearCurrent])
            ->count();

        $leads_second = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$firstDayOfMonthPastYearCurrent, $lastDayOfMonthPastYearCurrent])
            ->count();

        $leads_third = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$firstDayOfLastYearPast, $lastDayOfLastYearPast])
            ->count();

        $leads_fourth = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$firstDayOfMonthLastYearPast, $lastDayOfMonthLastYearPast])
            ->count();

        $data = [
            'dates' => [
                'lastYear' => $lastYear,
                'currentYear' => $currentYear,
                'monthCurrent' => $currentMonthFormatted,
                'monthLast' => $previousMonthFormatted,
                'monthCurrentNumber' => $currentMonthNumber,
                'monthLastNumber' => $previousMonthNumber
            ],

            'leads' =>[
                'leads_firts' => $leads_firts,
                'leads_second' => $leads_second,
                'leads_third' => $leads_third,
                'leads_fourth' => $leads_fourth,
                'leads_total' => $leads_total
            ]
        ];

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        $startDateSelected = Carbon::now()->subMonth()->startOfMonth()->format('d/m/Y');
        $endDateSelected = Carbon::now()->endOfMonth()->format('d/m/Y');

        return view('User.yearly',compact('company_data','surveys_list','wifi_list','api_list', 'datasource', 'legacy_list', 'data','startDateSelected','endDateSelected'));

    }

    public function getLeads(Request $request) {
        $monthStart = $request->input('month_start');
        $monthEnd = $request->input('month_end');
        $year = $request->input('year');
        $datasource = $request->input('datasource');
        $previousYear = $year - 1;

        if (!$monthStart || !$monthEnd || !$year) {
            return response()->json(['error' => 'Meses o año no enviados'], 400);
        }

        $monthStart = str_pad($monthStart, 2, '0', STR_PAD_LEFT);
        $monthEnd = str_pad($monthEnd, 2, '0', STR_PAD_LEFT);

        $startDate = Carbon::createFromFormat('Y-m-d', "$year-$monthStart-01")->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m-d', "$year-$monthEnd-01")->endOfMonth();


        $leads_selected_year = DB::table('data_source_registers')
            ->where('data_source_id', $datasource)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->count();

        $months = [
            '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril', '05' => 'Mayo', '06' => 'Junio',
            '07' => 'Julio', '08' => 'Agosto', '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
        ];

        $monthlyData = [];

        for ($month = (int)$monthStart; $month <= (int)$monthEnd; $month++) {
            $formattedMonth = str_pad($month, 2, '0', STR_PAD_LEFT);

            $selectedYearStartDate = Carbon::createFromFormat('Y-m-d', "$year-$formattedMonth-01")->startOfMonth();
            $selectedYearEndDate = Carbon::createFromFormat('Y-m-d', "$year-$formattedMonth-01")->endOfMonth();

            $previousYearStartDate = Carbon::createFromFormat('Y-m-d', "$previousYear-$formattedMonth-01")->startOfMonth();
            $previousYearEndDate = Carbon::createFromFormat('Y-m-d', "$previousYear-$formattedMonth-01")->endOfMonth();

            $monthName = $months[$formattedMonth];

            $leads_current = DB::table('data_source_registers')
                ->where('data_source_id', $datasource)
                ->whereBetween('data_source_registers.created_at', [$selectedYearStartDate, $selectedYearEndDate])
                ->count();

            $leads_previous = DB::table('data_source_registers')
                ->where('data_source_id', $datasource)
                ->whereBetween('data_source_registers.created_at', [$previousYearStartDate, $previousYearEndDate])
                ->count();

            $monthlyData[] = [
                'nMonth' => $month,
                'monthName' => $monthName,
                'leadsSelectedYear' => $leads_current,
                'leadsPreviousYear' => $leads_previous,
                'growth' => $leads_current - $leads_previous,
            ];
        }

        return response()->json([
            'Leads_selected_year' => $leads_selected_year,
            'monthlyData'       => $monthlyData,
            'Selected_year'     => $year,
            'Previous_year'     => $previousYear
        ]);
    }

    public function perfil(Request $request, DataSource $datasource) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$company_id)->get();

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        $totalRecords = DB::table('data_source_registers')
            ->where('data_source_registers.data_source_id','=',$datasource->id)
            ->count('data_source_registers.data_source_id');

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now();

        $selectedRecords = DB::table('data_source_registers')
            ->where('data_source_registers.data_source_id','=',$datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->count('data_source_registers.data_source_id');

        DB::statement("SET lc_time_names = 'es_ES'");

        $registers_data = DB::table('data_source_registers')
            ->leftJoin('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', '=', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                // Fecha de registro
                DB::raw('YEAR(data_source_registers.created_at) as year'),
                DB::raw('MONTH(data_source_registers.created_at) as month_number'),
                DB::raw('CONCAT(UCASE(LEFT(MONTHNAME(data_source_registers.created_at), 1)),
                                LCASE(SUBSTRING(MONTHNAME(data_source_registers.created_at), 2))) as month'),
                // Género
                DB::raw('SUM(CASE WHEN LOWER(leads.gender) = "m" THEN 1 ELSE 0 END) as M'),
                DB::raw('SUM(CASE WHEN LOWER(leads.gender) = "f" THEN 1 ELSE 0 END) as F'),
                DB::raw('SUM(CASE WHEN LOWER(leads.gender) NOT IN ("m", "f") OR leads.gender IS NULL THEN 1 ELSE 0 END) as gender_na'),

                // Edad
                DB::raw('SUM(CASE WHEN leads.birthday IS NULL OR TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) < 15 THEN 1 ELSE 0 END) as birthday_na'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) BETWEEN 15 AND 25 THEN 1 ELSE 0 END) as age_15_25'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) BETWEEN 26 AND 35 THEN 1 ELSE 0 END) as age_26_35'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) BETWEEN 36 AND 45 THEN 1 ELSE 0 END) as age_36_45'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) BETWEEN 46 AND 60 THEN 1 ELSE 0 END) as age_46_60'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) BETWEEN 61 AND 80 THEN 1 ELSE 0 END) as age_61_80'),
                DB::raw('SUM(CASE WHEN TIMESTAMPDIFF(YEAR, leads.birthday, CURDATE()) > 80 THEN 1 ELSE 0 END) as age_above_80')
            )
            ->groupBy('year', 'month_number', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month_number', 'asc')
            ->get();

        $total_gender_na = $registers_data->sum('gender_na');
        $total_M = $registers_data->sum('M');
        $total_F = $registers_data->sum('F');

        foreach ($registers_data as $row) {
            $row->gender_na_percentage = ($total_gender_na > 0) ? round(($row->gender_na / $total_gender_na) * 100) : 0;
            $row->M_percentage          = ($total_M > 0) ? round(($row->M / $total_M) * 100) : 0;
            $row->F_percentage          = ($total_F > 0) ? round(($row->F / $total_F) * 100) : 0;
        }

        $total_row = (object) [
            'year'                     => 'Totales',
            'month'                    => '',
            'gender_na'                => $total_gender_na,
            'M'                        => $total_M,
            'F'                        => $total_F,
            'total_gender_na_percentage' => ($selectedRecords > 0) ? round(($total_gender_na / $selectedRecords) * 100) : 0,
            'total_M_percentage' => ($selectedRecords > 0) ? round(($total_M / $selectedRecords) * 100) : 0,
            'total_F_percentage' => ($selectedRecords > 0) ? round(($total_F / $selectedRecords) * 100) : 0,
            'birthday_na'              => $registers_data->sum('birthday_na'),
            'age_15_25'                => $registers_data->sum('age_15_25'),
            'age_26_35'                => $registers_data->sum('age_26_35'),
            'age_36_45'                => $registers_data->sum('age_36_45'),
            'age_46_60'                => $registers_data->sum('age_46_60'),
            'age_61_80'                => $registers_data->sum('age_61_80'),
            'age_above_80'             => $registers_data->sum('age_above_80'),
        ];

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if ($request->ajax()) {
            return response()->json([
                'registers_data' => $registers_data,
                'total_row' => $total_row,
                'totalRecords' => $totalRecords,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'selectedRecords' => $selectedRecords
            ]);
        }

        return view('User.perfil',compact(
            'company_data',
            'surveys_list',
            'wifi_list',
            'api_list',
            'datasource',
            'registers_data',
            'total_row',
            'totalRecords',
            'startDateSelected',
            'endDateSelected',
            'selectedRecords'
        ));
    }

    public function region(DataSource $datasource, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$company_id)->get();

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        $totalRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now();

        $selectedRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Country
        $registers_country = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.country, "No especificado") as country'),
                DB::raw('COUNT(*) as countries')
            )
            ->groupBy('leads.country')
            ->get();

        // State
        $registers_state = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.state, "No especificado") as state'),
                DB::raw('COUNT(*) as states')
            )
            ->groupBy('leads.state')
            ->get();

        // City
        $registers_city = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.city, "No especificado") as city'),
                DB::raw('COUNT(*) as cities')
            )
            ->groupBy('leads.city')
            ->get();

        // Country percentage
        $totalCountries = $registers_country->sum('countries');
        $registers_country->transform(function ($item) use ($totalCountries) {
            $item->percentage = $totalCountries > 0 ? round(($item->countries / $totalCountries) * 100) : 0;
            return $item;
        });

        // State percentage
        $totalStates = $registers_state->sum('states');
        $registers_state->transform(function ($item) use ($totalStates) {
            $item->percentage = $totalStates > 0 ? round(($item->states / $totalStates) * 100) : 0;
            return $item;
        });

        // City percentage
        $totalCities = $registers_city->sum('cities');
        $registers_city->transform(function ($item) use ($totalCities) {
            $item->percentage = $totalCities > 0 ? round(($item->cities / $totalCities) * 100) : 0;
            return $item;
        });

        $totalPercentageCountries = $registers_country->sum('percentage');
        $totalPercentageStates = $registers_state->sum('percentage');
        $totalPercentageCities = $registers_city->sum('percentage');

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if ($request->ajax()) {
            return response()->json([
                'registers_country' => $registers_country,
                'registers_state' => $registers_state,
                'registers_city' => $registers_city,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'selectedRecords' => $selectedRecords,
                'totalCountries' => $totalCountries,
                'totalStates' => $totalStates,
                'totalCities' => $totalCities,
                'totalPercentageCountries' => $totalPercentageCountries,
                'totalPercentageStates' => $totalPercentageStates,
                'totalPercentageCities' => $totalPercentageCities
            ]);
        }

        return view('User.region', compact(
            'company_data', 'surveys_list', 'wifi_list', 'api_list', 'datasource', 'legacy_list',
            'registers_country', 'registers_state', 'registers_city',
            'startDateSelected', 'endDateSelected', 'totalRecords', 'selectedRecords',
            'totalCountries', 'totalStates', 'totalCities',
            'totalPercentageCountries', 'totalPercentageStates', 'totalPercentageCities'

        ));
    }

    public function profession(DataSource $datasource, Request $request) {
        $user = Auth::user();
        $company_id = $user->company_id;

        $company_data = Company::where('id',$company_id)->get();

        $surveys_list = DataSource::where('company_id',$company_id)
            ->where('type','survey')
            ->get();

        $wifi_list = DataSource::where('company_id',$company_id)
            ->where('type','wifi')
            ->get();

        $api_list = DataSource::where('company_id',$company_id)
            ->where('type','api')
            ->get();

        $legacy_list = DataSource::where('company_id',$company_id)
            ->where('type','legacy')
            ->get();

        $totalRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->count();

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now();

        $selectedRecords = DB::table('data_source_registers')
            ->where('data_source_id', $datasource->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Professional
        $registers_job = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', '=', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.job, "No especificado") as job'),
                DB::raw('COUNT(*) as jobs')
            )
            ->groupBy('leads.job')
            ->get();

        // Industry
        $registers_industry = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', '=', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.industry, "No especificado") as industry'),
                DB::raw('COUNT(*) as industries')
            )
            ->groupBy('leads.industry')
            ->get();

        // Company
        $registers_company = DB::table('data_source_registers')
            ->join('leads', 'data_source_registers.lead_id', '=', 'leads.id')
            ->where('data_source_registers.data_source_id', $datasource->id)
            ->whereBetween('data_source_registers.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COALESCE(leads.company, "No especificado") as company'),
                DB::raw('COUNT(*) as companies')
            )
            ->groupBy('leads.company')
            ->get();

        // Job percentage
        $totalJobs = $registers_job->sum('jobs');
        $registers_job->transform(function ($item) use ($totalJobs) {
            $item->percentage = $totalJobs > 0 ? round(($item->jobs / $totalJobs) * 100) : 0;
            return $item;
        });

        // Industry percentage
        $totalIndustries = $registers_industry->sum('industries');
        $registers_industry->transform(function ($item) use ($totalIndustries) {
            $item->percentage = $totalIndustries > 0 ? round(($item->industries / $totalIndustries) * 100) : 0;
            return $item;
        });

        // Company percentage
        $totalCompanies = $registers_company->sum('companies');
        $registers_company->transform(function ($item) use ($totalCompanies) {
            $item->percentage = $totalCompanies > 0 ? round(($item->companies / $totalCompanies) * 100) : 0;
            return $item;
        });

        $totalPercentageJobs = $registers_job->sum('percentage');
        $totalPercentageIndustries = $registers_industry->sum('percentage');
        $totalPercentageCompanies = $registers_company->sum('percentage');

        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if ($request->ajax()) {
            return response()->json([
                'registers_job' => $registers_job,
                'registers_industry' => $registers_industry,
                'registers_company' => $registers_company,
                'totalJobs' => $totalJobs,
                'totalIndustries' => $totalIndustries,
                'totalCompanies' => $totalCompanies,
                'selectedRecords' => $selectedRecords,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'totalPercentageJobs' => $totalPercentageJobs,
                'totalPercentageIndustries' => $totalPercentageIndustries,
                'totalPercentageCompanies' => $totalPercentageCompanies
            ]);
        }

        return view('User.profession',compact('company_data','surveys_list','wifi_list','api_list', 'datasource','legacy_list','registers_job',
        'registers_industry','registers_company','totalRecords', 'startDateSelected', 'endDateSelected','selectedRecords',
        'totalPercentageJobs', 'totalPercentageIndustries', 'totalPercentageCompanies', 'totalJobs', 'totalIndustries', 'totalCompanies'));
    }

    public function preferences(DataSource $datasource, Request $request) {

        $user = Auth::user();
        $company_id = $user->company_id;

        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now();

        $company_data = Company::where('id', $company_id)->get();

        $surveys_list = DataSource::where('company_id', $company_id)
            ->where('type', 'survey')
            ->get();

        $wifi_list = DataSource::where('company_id', $company_id)
            ->where('type', 'wifi')
            ->get();

        $api_list = DataSource::where('company_id', $company_id)
            ->where('type', 'api')
            ->get();

        $legacy_list = DataSource::where('company_id', $company_id)
            ->where('type', 'legacy')
            ->get();

        $baseQuery2 = DB::table('data_source_register_details as dsrd')
            ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->join('input_fields as inf', 'dsrd.id_field', '=', 'inf.id_field')
            ->where('ds.id', $datasource->id);

        $selectResultsAll = (clone $baseQuery2)
            ->select([
                'dsrd.value',
                'dsrd.id_field',
                'inf.label as question',
                DB::raw('COUNT(dsrd.value) as count')
            ])
            ->where('inf.type', 'select')
            ->groupBy(['dsrd.value', 'dsrd.id_field', 'inf.label'])
            ->get()
            ->groupBy('question')
            ->map(function ($group) {
                $totalResponses = $group->sum('count');

                $answers = collect();
                $answers = $group->map(function ($item) use ($totalResponses) {
                    return [
                        'value' => $item->value,
                        'count' => $item->count,
                        'percentage' => round(($item->count * 100) / $totalResponses, 0)
                    ];
                });

                $totalPercentage = $answers->sum('percentage');
                $difference = round(100 - $totalPercentage, 2);

                if ($difference !== 0 && $answers->isNotEmpty()) {

                    $maxIndex = $answers->keys()->first(function ($key) use ($answers) {
                        return $answers[$key]['percentage'] == $answers->max('percentage');
                    });

                    $answersArray = $answers->toArray();
                    $answersArray[$maxIndex]['percentage'] = round($answersArray[$maxIndex]['percentage'] + $difference, 2);
                    $answers = collect($answersArray);
                }

                return [
                    'id_field' => $group->first()->id_field,
                    'total_responses' => $totalResponses,
                    'answers' => $answers,
                    'total_percentage' => number_format($answers->sum('percentage'), 0, '.', '')
                ];
            });

        $totalRecords = $selectResultsAll->sum('total_responses');

        $baseQuery = DB::table('data_source_register_details as dsrd')
            ->join('data_source_registers as dsr', 'dsrd.data_source_register_id', '=', 'dsr.id')
            ->join('data_sources as ds', 'dsr.data_source_id', '=', 'ds.id')
            ->join('input_fields as inf', 'dsrd.id_field', '=', 'inf.id_field')
            ->whereBetween('dsr.created_at', [$startDate, $endDate])
            ->where('ds.id', $datasource->id);

        // Respuestas Select
        $selectResults = (clone $baseQuery)
            ->select([
                'dsrd.value',
                'dsrd.id_field',
                'inf.label as question',
                DB::raw('COUNT(dsrd.value) as count')
            ])
            ->where('inf.type', 'select')
            ->groupBy(['dsrd.value', 'dsrd.id_field', 'inf.label'])
            ->get()
            ->groupBy('question')
            ->map(function ($group) {
                $totalResponses = $group->sum('count');

                $answers = collect();
                $answers = $group->map(function ($item) use ($totalResponses) {
                    return [
                        'value' => $item->value,
                        'count' => $item->count,
                        'percentage' => round(($item->count * 100) / $totalResponses, 0)
                    ];
                });

                $totalPercentage = $answers->sum('percentage');
                $difference = round(100 - $totalPercentage, 2);

                if ($difference !== 0 && $answers->isNotEmpty()) {

                    $maxIndex = $answers->keys()->first(function ($key) use ($answers) {
                        return $answers[$key]['percentage'] == $answers->max('percentage');
                    });

                    $answersArray = $answers->toArray();
                    $answersArray[$maxIndex]['percentage'] = round($answersArray[$maxIndex]['percentage'] + $difference, 2);
                    $answers = collect($answersArray);
                }

                return [
                    'id_field' => $group->first()->id_field,
                    'total_responses' => $totalResponses,
                    'answers' => $answers,
                    'total_percentage' => number_format($answers->sum('percentage'), 0, '.', '')
                ];
            });

        // Obtener número total de registros
        $selectedRecords = $selectResults->sum('total_responses');


        $startDateSelected = $startDate->format('d/m/Y');
        $endDateSelected = $endDate->format('d/m/Y');

        if(request()->ajax()) {
            return response()->json([
                'selectResults' => $selectResults,
                'startDateSelected' => $startDateSelected,
                'endDateSelected' => $endDateSelected,
                'selectedRecords' => $selectedRecords
            ]);
        }

        return view('User.preferences', compact('company_data', 'surveys_list', 'wifi_list', 'api_list', 'datasource', 'legacy_list', 'selectResults','selectedRecords','startDateSelected','endDateSelected','totalRecords'));
    }

}

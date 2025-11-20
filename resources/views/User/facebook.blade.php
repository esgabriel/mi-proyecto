@extends('layouts.user')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <!-- Grafica-->
            <div class="row">
                <!-- Impresiones y Alcance -->
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Impresiones y alcance</h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                <li><a  data-toggle="modal" data-target=".bs-graphic-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="">
                                <div class="demo-container">
                                    <canvas id="impresiones-face" height="100" style="height: 100px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End impresiones y Alcance-->

                <!-- Desglose de interacciones-->
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Desglose de interacciones</h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                <li><a  data-toggle="modal" data-target=".bs-graphic2-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="">
                                <div class="demo-container">
                                    <canvas id="desglose" height="100" style="height: 100px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end desglose-->

            </div>
            <!--end grafica-->

            <!-- row table-->
            <div class="row" ng-controller="FacebookHome">
                <div class="col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Resumen</h2>
                            <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                                <li><a  data-toggle="modal" data-target=".bs-example-modal-sm"><i class="fa fa-info-circle"></i></a></li>
                            </ul>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <table id="dataRegistersFace" class="table table-striped table-bordered dt-responsive nowrap"  cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Nombre</th>
                                    <th>Impresiones</th>
                                    <th>Alcance</th>
                                    <th>Reacciones</th>
                                    <th>Interacciones</th>
                                    <th> </th>
                                </tr>
                                </thead>
                                <tbody>
                           
                             
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td> 
                                            <button data-rel="" class="btn btn-xs btn-success btn_detail"> @lang('global.detail')
                                            </button> 
                                        </td>

                                    </tr>
                            
                           
                                </tbody>
                            </table>

                            <!-- Detail Modal -->
                            <div class="modal  detailModal" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-md">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                                            </button>
                                            <h4 class="modal-title" id="myModalLabel2"> @lang('marketing/facebookAd/home.DetailFor'): <% detail.name %>  </h4>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.scope_label') </th>
                                                    <td><%detail.reach%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.views_label') </th>
                                                    <td><%detail.impresions%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.interactions')</th>
                                                    <td><%detail.interactions%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.reactions_label')</th>
                                                    <td><%detail.reactions%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.page_engagement')</th>
                                                    <td><%detail.page_participations%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.link_click')</th>
                                                    <td><%detail.clicks%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.shared_publication')</th>
                                                    <td><%detail.shareds%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.vist_page_des')</th>
                                                    <td><%detail.visits%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.cpm')</th>
                                                    <td>$ <%detail.cpp%></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.spend')</th>
                                                    <td>$ <%detail.spend%></td>
                                                </tr>
                                            </table>

                                            <h3>@lang('marketing/facebookAd/home.cost_per_action') </h3>

                                            <table class="table table-bordered table-hover">
                                                <tr>
                                                    <th>@lang('marketing/facebookAd/home.action')</th>
                                                    <th>@lang('marketing/facebookAd/home.cost')</th>
                                                </tr>
                                                <tr ng-repeat="action in detail.cost_per_action">
                                                    <td><%action.label%></td>
                                                    <td>$ <%  action.value | number : 2 %></td>
                                                </tr>
                                            </table>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('global.close_label')</button>
                                        </div>

                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
            <!-- end trow table-->

            <!-- start Modal -->
            <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">@lang('global.glossary_label')</h4>
                        </div>
                        <div class="modal-body">
                            <p><b>@lang('marketing/facebookAd/home.scope_label'):</b> @lang('marketing/facebookAd/home.scopeDescription_label')</p>
                            <p><b>@lang('marketing/facebookAd/home.views_label'):</b> @lang('marketing/facebookAd/home.viewsDescription_label')</p>
                            <p><b>@lang('marketing/facebookAd/home.interactions'):</b> @lang('marketing/facebookAd/home.interactionsDesc_label')</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('global.close_label')</button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end Modal-->

            <!-- start Graphic Modal -->
            <div class="modal fade bs-graphic-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">@lang('global.glossary_label')</h4>
                        </div>
                        <div class="modal-body">
                            <p><b>@lang('marketing/facebookAd/home.views_label'):</b> @lang('marketing/facebookAd/home.viewsDescription_label')</p>
                            <p><b>@lang('marketing/facebookAd/home.scope_label'):</b> @lang('marketing/facebookAd/home.scopeDescription_label')</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('global.close_label')</button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end Graphic Modal-->

            <!-- start Graphic2 Modal -->
            <div class="modal fade bs-graphic2-modal-sm" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title" id="myModalLabel2">@lang('global.glossary_label')</h4>
                        </div>
                        <div class="modal-body">
                            <p><b>@lang('marketing/facebookAd/home.interactions_label'):</b> @lang('marketing/facebookAd/home.interactionsDesc_label')</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('global.close_label')</button>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end Graphic2 Modal-->



        </div>
    </div>
    <!-- end row pral-->
    <!-- marca el fin del controlallor> -->
@stop()
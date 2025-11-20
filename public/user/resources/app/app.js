angular.module('appReportes', ['ui.router', 'appReportes.controllers', 'appReportes.services'])
	
	

	.config(function($stateProvider, $urlRouterProvider, $interpolateProvider) {
		    $interpolateProvider.startSymbol('<%');
    		$interpolateProvider.endSymbol('%>');
			/*$stateProvider
			
			.state('/',{
				url:'/',
				templateUrl:'views/eventsTable.html',
				controller:'ctrlHome'
			})
			.state('questions',{
				url:'/questions',
				templateUrl:'views/questions.html',
				controller:'ctrlQuestions'
			})

			$urlRouterProvider.otherwise('/');*/
	})

	/*.config(function($stateProvider, $urlRouterProvider){
		$stateProvider
		.state('alta',{
			url:'/alta',
			templateUrl:'views/alta.html',
			controller:'ctrAlta'
		})
		.state('editar',{
			url:'/editar/{id}',
			templateUrl:'views/editar.html',
			controller:'ctrEditar'
		})

		$urlRouterProvider.otherwise('alta');
	})*/
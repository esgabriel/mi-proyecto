angular.module('appReportes.services', [])

.factory('Reportes', function($http) {
    
    function getDataSummary(idEvent, startDate, endDate,type){ //Obntiene los registros por pregunta y agrupados por fecha
    	return $http({method:"GET", url:"api/"+idEvent+"/"+startDate+"/"+endDate+"/"+type}).then(function(result){
            return result.data;
        });
    }  
    
    function getDataDashboar(params){ //Obntiene los registros para el dashboard
    	return $http({method:"POST", url:"api/dashboard", data:params}).then(function(result){
            return result.data;
        });   
    }
    
   function getDataRegisters(params){ //Obntiene los registros para el dashboard
    	return $http({method:"POST", url:"api", data:params}).then(function(result){
            return result.data;
        });
    }
    function getDataResults(params){ //Obntiene los registros por pregunta y agrupados por fecha
    	return $http({method:"POST", url:"api", data:params}).then(function(result){
            return result.data;
        });
    }
    function getDataFrecuency(idEvent, email){
    	return $http({method:"GET", url:"api/"+idEvent+"/"+email}).then(function(result){
            return result.data;
        });
    }
    function getDataCuality(params){
    	return $http({method:"POST", url:"api", data:params}).then(function(result){
            return result.data;
        });
    }
    
    function getDataQuestions(params){
    	return $http({method:"POST", url:"api", data:params}).then(function(result){
            return result.data;
        });
    }
    
    function deleteRegister(idRegister){ //Elimina registro seleccionado
    	return $http({method:"GET", url:"api/"+idRegister}).then(function(result){
            return result.data;
        });
    }

    function getDetailRegister(id){
        return $http({method:"GET", url:"api/registerDetail/"+id}).then(function(result){
            return result.data;
        });
    }

    function getQuestions(id){
        return $http({method:"GET", url:"api/questions/"+id}).then(function(result){
            return result.data;
        });
    }
    function getQuestionsName(id){
        return $http({method:"GET", url:"api/name_question/"+id}).then(function(result){
            return result.data;
        });
    }
    function getIdByName(id){
        return $http({method:"GET", url:"api/get_id/"+id}).then(function(result){
            return result.data;
        });
    }
        
    return { 
    	
        getDataSummary: function(idEvent, startDate, endDate, type){
    		return getDataSummary(idEvent, startDate, endDate, type);
    	},
        
        getDataDashboar: function(params){
    		return getDataDashboar(params);
    	},
        getDataRegisters: function(params){
    		return getDataRegisters(params);
    	},
        getDataResults: function(params){
    		return getDataResults(params);
    	},
        getDataFrecuency: function(idEvent, email){
    		return getDataFrecuency(idEvent, email);
    	},        
        getDataCuality: function(params){
    		return getDataCuality(params);
    	},
        getDataQuestions: function(params){
    		return getDataQuestions(params);
    	},
       deleteRegister: function(idRegister){
    		return deleteRegister(idRegister);
    	},
    	getDetailRegister: function(idRegister){
            return getDetailRegister(idRegister);
        },
        getQuestions: function(idRegister){
            return getQuestions(idRegister);
        },

        getQuestionsName: function(idRegister){
            return getQuestionsName(idRegister);
        },

        getIdByName: function(idRegister){
            return getIdByName(idRegister);
        }

    	/**/
        
    };
});


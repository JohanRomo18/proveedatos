var app = angular.module('employeeApp', ['ngRoute']);

app.constant('API_URL', 'backend/api.php');

app.config(function($routeProvider) {
    $routeProvider
    .when('/dashboard', {
        template: '<dashboard-main></dashboard-main>'
    })
    .when('/', {
        template: '<empleado-lista></empleado-lista>'
    })
    .when('/agregar', {
        template: '<empleado-formulario></empleado-formulario>'
    })
    .when('/editar/:id', {
        template: '<empleado-formulario></empleado-formulario>'
    })
    .when('/reporte', {
        template: '<empleado-reporte></empleado-reporte>'
    })
    .otherwise({
        redirectTo: '/dashboard'
    });
});

app.factory('ValidadorCedula', function() {
    return {
        esValida: function(cedula) {
            if (cedula.length !== 10) return false;
            
            var digito_region = cedula.substring(0, 2);
            if (digito_region < 1 || digito_region > 24) return false;
            
            var ultimo_digito = cedula.substring(9, 10);
            var pares = parseInt(cedula.substring(1, 2)) + parseInt(cedula.substring(3, 4)) + parseInt(cedula.substring(5, 6)) + parseInt(cedula.substring(7, 8));
            var impares = 0;
            for (var i = 0; i < 9; i += 2) {
                var d = parseInt(cedula.substring(i, i + 1)) * 2;
                if (d > 9) d -= 9;
                impares += d;
            }
            
            var suma = pares + impares;
            var decima = (Math.floor(suma / 10) + 1) * 10;
            var digito_validador = decima - suma;
            
            if (digito_validador == 10) digito_validador = 0;
            
            return digito_validador == ultimo_digito;
        }
    };
});

app.directive('validarCedula', ['ValidadorCedula', function(ValidadorCedula) {
    return {
        require: 'ngModel',
        link: function(scope, element, attr, mCtrl) {
            function miValidacion(valor) {
                if (valor && valor.length === 10) {
                    var esValida = ValidadorCedula.esValida(valor);
                    mCtrl.$setValidity('cedulaEcuatoriana', esValida);
                } else {
                    mCtrl.$setValidity('cedulaEcuatoriana', false);
                }
                return valor;
            }
            mCtrl.$parsers.push(miValidacion);
        }
    };
}]);

app.directive('soloNumeros', function () {
    return {
        require: 'ngModel',
        link: function (scope, element, attr, ngModelCtrl) {
            function filtroEntrada(texto) {
                if (texto) {
                    var entradaTransformada = texto.replace(/[^0-9]/g, '');
                    if (entradaTransformada !== texto) {
                        ngModelCtrl.$setViewValue(entradaTransformada);
                        ngModelCtrl.$render();
                    }
                    return entradaTransformada;
                }
                return undefined;
            }
            ngModelCtrl.$parsers.push(filtroEntrada);
        }
    };
});

app.component('dashboardMain', {
    templateUrl: 'frontend/views/dashboard.html',
    controllerAs: 'vm',
    controller: function($http, API_URL) {
        var vm = this;
        vm.estadisticas = {};
        vm.empleadosRecientes = [];

        vm.$onInit = function() {
            vm.obtenerEstadisticas();
            vm.obtenerEmpleadosRecientes();
        };

        vm.obtenerEstadisticas = function() {
            $http.get(API_URL + '?action=dashboard')
            .then(function(respuesta) {
                vm.estadisticas = respuesta.data;
            }, function(error) {
                console.error('Error al cargar estadísticas:', error);
                vm.estadisticas = {
                    totalEmpleados: 0,
                    totalProvincias: 0,
                    jornadaCompleta: 0,
                    jornadaParcial: 0,
                    departamentos: [],
                    promedioSueldo: 0,
                    maxSueldo: 0,
                    minSueldo: 0,
                    totalNomina: 0
                };
            });
        };

        vm.obtenerEmpleadosRecientes = function() {
            $http.get(API_URL + '?action=employees')
            .then(function(respuesta) {
                vm.empleadosRecientes = respuesta.data.sort(function(a, b) {
                    return new Date(b.fecha_creacion) - new Date(a.fecha_creacion);
                });
            }, function(error) {
                console.error('Error al cargar empleados recientes:', error);
                vm.empleadosRecientes = [];
            });
        };

        vm.formatearFecha = function(fecha) {
            if (!fecha) return '';
            var date = new Date(fecha);
            return date.toLocaleDateString('es-EC');
        };
    }
});

app.component('empleadoLista', {
    templateUrl: 'frontend/views/list.html',
    controllerAs: 'vm',
    controller: function($http, API_URL, $location) {
        var vm = this;
        vm.empleados = [];
        vm.busqueda = '';

        vm.$onInit = function() {
            vm.obtenerEmpleados();
        };

        vm.obtenerEmpleados = function() {
            $http.get(API_URL + '?action=employees')
            .then(function(respuesta) {
                vm.empleados = respuesta.data;
            }, function(error) {
                if(error.status !== 404) {
                    alert('Error al cargar empleados');
                }
            });
        };

        vm.eliminarEmpleado = function(id) {
            if(confirm('¿Está seguro de eliminar este empleado?')) {
                $http({
                    method: 'DELETE',
                    url: API_URL + '?action=employees',
                    data: {id: id},
                    headers: {'Content-Type': 'application/json'}
                }).then(function(respuesta) {
                    vm.obtenerEmpleados();
                }, function(error) {
                    alert('Error al eliminar');
                });
            }
        };

        vm.editarEmpleado = function(id) {
            $location.path('/editar/' + id);
        };
    }
});

app.component('empleadoFormulario', {
    templateUrl: 'frontend/views/form.html',
    controllerAs: 'vm',
    controller: function($http, API_URL, $routeParams, $location) {
        var vm = this;
        vm.empleado = {};
        vm.provincias = [];
        vm.esEdicion = false;

        vm.$onInit = function() {
            $http.get(API_URL + '?action=provinces')
            .then(function(respuesta) {
                vm.provincias = respuesta.data;
            });

            if($routeParams.id) {
                vm.esEdicion = true;
                $http.get(API_URL + '?action=employees&id=' + $routeParams.id)
                .then(function(respuesta) {
                    vm.empleado = respuesta.data;
                    if(vm.empleado.fecha_nacimiento) {
                        vm.empleado.fecha_nacimiento = new Date(vm.empleado.fecha_nacimiento);
                    }
                    if(vm.empleado.fecha_ingreso) {
                        vm.empleado.fecha_ingreso = new Date(vm.empleado.fecha_ingreso);
                    }
                });
            }
        };

        vm.guardarFormulario = function(esValido) {
            if(esValido) {
                var metodo = vm.esEdicion ? 'PUT' : 'POST';
                
                var datosEnviar = angular.copy(vm.empleado);
                if(datosEnviar.fecha_nacimiento) {
                    var d = new Date(datosEnviar.fecha_nacimiento);
                    var mes = '' + (d.getMonth() + 1);
                    var dia = '' + d.getDate();
                    var anio = d.getFullYear();

                    if (mes.length < 2) mes = '0' + mes;
                    if (dia.length < 2) dia = '0' + dia;

                    datosEnviar.fecha_nacimiento = [anio, mes, dia].join('-');
                }

                if(datosEnviar.fecha_ingreso) {
                    var d2 = new Date(datosEnviar.fecha_ingreso);
                    var mes2 = '' + (d2.getMonth() + 1);
                    var dia2 = '' + d2.getDate();
                    var anio2 = d2.getFullYear();

                    if (mes2.length < 2) mes2 = '0' + mes2;
                    if (dia2.length < 2) dia2 = '0' + dia2;

                    datosEnviar.fecha_ingreso = [anio2, mes2, dia2].join('-');
                }

                $http({
                    method: metodo,
                    url: API_URL + '?action=employees',
                    data: datosEnviar,
                    headers: {'Content-Type': 'application/json'}
                }).then(function(respuesta) {
                    $location.path('/');
                }, function(error) {
                    alert('Error al guardar datos. Revise que la información esté completa.');
                });
            } else {
                alert('Por favor, corrija los errores en el formulario.');
            }
        };
    }
});

app.component('empleadoReporte', {
    templateUrl: 'frontend/views/report.html',
    controllerAs: 'vm',
    controller: function($http, API_URL) {
        var vm = this;
        vm.empleados = [];
        vm.ordenarPor = 'nombres';
        vm.ordenReverso = false;
        vm.busqueda = '';

        vm.$onInit = function() {
            vm.obtenerEmpleados();
        };

        vm.obtenerEmpleados = function() {
            $http.get(API_URL + '?action=employees')
            .then(function(respuesta) {
                vm.empleados = respuesta.data;
            });
        };

        vm.ordenarDatos = function(columna) {
            if (vm.ordenarPor === columna) {
                vm.ordenReverso = !vm.ordenReverso;
            } else {
                vm.ordenarPor = columna;
                vm.ordenReverso = false;
            }
        };

        vm.obtenerClaseOrden = function(columna) {
            if (vm.ordenarPor === columna) {
                return vm.ordenReverso ? 'fas fa-sort-down active' : 'fas fa-sort-up active';
            }
            return 'fas fa-sort';
        };

        vm.formatearFecha = function(fecha) {
            if (!fecha) return '';
            var date = new Date(fecha);
            return date.toLocaleDateString('es-EC');
        };
    }
});

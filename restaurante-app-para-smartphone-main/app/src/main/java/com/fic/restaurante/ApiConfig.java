package com.fic.restaurante;

public class ApiConfig {

    private static final String BASE_URL = "http://10.0.2.2:8000";

    // APIS NECESARIAS PARA ANDROID STUDIO
    public static final String API_LOGIN = BASE_URL + "/api/login";
    public static final String API_PLATILLOS = BASE_URL + "/api/platillos";
    public static final String API_ORDENES = BASE_URL + "/api/ordenes";
    public static final String API_EMPLEADOS = BASE_URL + "/api/empleados";
    public static final String API_DASHBOARD = BASE_URL + "/api/dashboard";
    public static final String API_ROLES = BASE_URL + "/api/roles";
    public static final String API_VERIFICAR_CORREO = BASE_URL + "/api/verificar-correo";
    public static final String API_CAMBIAR_CONTRASENA = BASE_URL + "/api/cambiar-contrasena";
    
    // Obtener URL base
    public static String getBaseUrl() {
        return BASE_URL;
    }
}


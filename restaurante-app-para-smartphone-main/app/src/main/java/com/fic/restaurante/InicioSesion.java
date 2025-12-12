package com.fic.restaurante;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONException;
import org.json.JSONObject;

public class InicioSesion extends AppCompatActivity {

    EditText correo_emple, contrasena_emple;
    Button btnIniciar;
    private SessionManager sessionManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.inicio_sesion);

        sessionManager = new SessionManager(this);
        
        // Verificar si ya está logueado
        if (sessionManager.isLoggedIn()) {
            Intent intent = new Intent(InicioSesion.this, Menuopciones.class);
            startActivity(intent);
            finish();
            return;
        }

        correo_emple = findViewById(R.id.txtcorreo_empleado);
        contrasena_emple = findViewById(R.id.txtcontrasena_empleado);
        btnIniciar = findViewById(R.id.btnIniciar);

        btnIniciar.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View view) {
                realizarLogin();
            }
        });
    }

    private void realizarLogin() {
        String correo = correo_emple.getText().toString().trim();
        String password = contrasena_emple.getText().toString().trim();

        if (correo.isEmpty() || password.isEmpty()) {
            Toast.makeText(this, "Por favor complete todos los campos", Toast.LENGTH_SHORT).show();
            return;
        }

        RequestQueue queue = Volley.newRequestQueue(this);
        
        JSONObject jsonBody = new JSONObject();
        try {
            jsonBody.put("correo_empleado", correo);
            jsonBody.put("password", password);
        } catch (JSONException e) {
            e.printStackTrace();
        }

        JsonObjectRequest request = new JsonObjectRequest(Request.Method.POST, ApiConfig.API_LOGIN, jsonBody,
                new Response.Listener<JSONObject>() {
                    @Override
                    public void onResponse(JSONObject response) {
                        try {
                            String status = response.getString("status");
                            if (status.equals("success")) {
                                Toast.makeText(InicioSesion.this, "Inicio de sesión exitoso", Toast.LENGTH_SHORT).show();
                                obtenerDatosEmpleado(correo, queue);
                            } else {
                                String message = response.optString("message", "Credenciales incorrectas");
                                Toast.makeText(InicioSesion.this, message, Toast.LENGTH_SHORT).show();
                            }
                        } catch (JSONException e) {
                            e.printStackTrace();
                            Toast.makeText(InicioSesion.this, "Error al procesar respuesta: " + e.getMessage(), Toast.LENGTH_SHORT).show();
                        }
                    }
                },
                new Response.ErrorListener() {
                    @Override
                    public void onErrorResponse(VolleyError error) {
                        String errorMsg = "Error de conexión";
                        String detalles = "";
                        
                        if (error.networkResponse != null) {
                            int statusCode = error.networkResponse.statusCode;
                            try {
                                String responseBody = new String(error.networkResponse.data, "utf-8");
                                detalles = "\nRespuesta: " + responseBody;
                            } catch (Exception e) {
                                detalles = "\nCódigo: " + statusCode;
                            }
                            
                            if (statusCode == 401) {
                                errorMsg = "Credenciales incorrectas";
                            } else if (statusCode == 404) {
                                errorMsg = "Ruta no encontrada (404). Verifica:\n1. Que php artisan serve esté corriendo\n2. URL: " + ApiConfig.API_LOGIN + "\n3. Que las rutas API estén registradas en bootstrap/app.php";
                            } else if (statusCode == 500) {
                                errorMsg = "Error del servidor (500). Revisa los logs de Laravel";
                            } else {
                                errorMsg = "Error HTTP " + statusCode + detalles;
                            }
                        } else {
                            // Error de red (sin respuesta del servidor)
                            if (error.getMessage() != null) {
                                String msg = error.getMessage();
                                if (msg.contains("Unable to resolve host") || msg.contains("10.0.2.2")) {
                                    errorMsg = "No se puede conectar al servidor.\n\nVerifica:\n1. php artisan serve está corriendo\n2. URL en ApiConfig.java: " + ApiConfig.getBaseUrl() + "\n3. Si usas dispositivo físico, cambia a tu IP local (ej: http://192.168.1.X:8000)";
                                } else if (msg.contains("Connection refused")) {
                                    errorMsg = "Conexión rechazada.\n\nVerifica:\n1. php artisan serve está corriendo en el puerto 8000\n2. El servidor está escuchando en 0.0.0.0:8000";
                                } else {
                                    errorMsg = "Error de red: " + msg;
                                }
                            } else {
                                errorMsg = "Error de conexión.\n\nVerifica:\n- Servidor Laravel corriendo (php artisan serve)\n- URL correcta en ApiConfig.java\n- Permisos de internet en AndroidManifest.xml\n- Misma red WiFi (si usas dispositivo físico)";
                            }
                        }
                        
                        android.util.Log.e("LoginError", "Error completo: " + error.toString() + detalles);
                        Toast.makeText(InicioSesion.this, errorMsg, Toast.LENGTH_LONG).show();
                        error.printStackTrace();
                    }
                });

        queue.add(request);
    }

    private void obtenerDatosEmpleado(String correo, RequestQueue queue) {
        JsonArrayRequest empleadosRequest = new JsonArrayRequest(Request.Method.GET, ApiConfig.API_EMPLEADOS, null,
                response -> {
                    try {
                        for (int i = 0; i < response.length(); i++) {
                            JSONObject empleado = response.getJSONObject(i);
                            String correoEmpleado = empleado.optString("correo_empleado");
                            if (correo.equalsIgnoreCase(correoEmpleado)) {
                                String id = empleado.optString("Id_empleado", "");
                                String nombre = empleado.optString("nombre_empleado", correo);
                                String rfc = empleado.optString("rfc_empleado", "");
                                String celular = empleado.optString("celular_empleado", "");
                                // El backend devuelve "role" (singular)
                                String rol = empleado.optString("role", empleado.optString("rol", "Empleado"));

                                sessionManager.createLoginSession(correoEmpleado, nombre, id, rol, rfc, celular);
                                irAlMenu();
                                return;
                            }
                        }
                    } catch (JSONException e) {
                        e.printStackTrace();
                    }
                    // Si no lo encontramos, guardar solo correo
                    sessionManager.createLoginSession(correo, correo, "", "Empleado");
                    irAlMenu();
                },
                error -> {
                    sessionManager.createLoginSession(correo, correo, "", "Empleado");
                    irAlMenu();
                });

        queue.add(empleadosRequest);
    }

    private void irAlMenu() {
        Intent intent = new Intent(InicioSesion.this, Menuopciones.class);
        startActivity(intent);
        finish();
    }

    public void inicio(View view){
        Intent Inicio = new Intent(this, Inicio.class);
        startActivity(Inicio);
    }
}

package com.fic.restaurante;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONException;
import org.json.JSONObject;

public class PerfilActivity extends AppCompatActivity {

    private EditText etNombre, etCorreo, etRFC, etCelular;
    private EditText etContrasenaActual, etNuevaContrasena, etConfirmarContrasena;
    private TextView tvEmail;
    private Button btnGuardar, btnCambiarContrasena, btnCerrarSesion;
    private SessionManager sessionManager;
    private RequestQueue requestQueue;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_perfil);

        sessionManager = new SessionManager(this);
        requestQueue = Volley.newRequestQueue(this);

        etNombre = findViewById(R.id.et_nombre);
        etCorreo = findViewById(R.id.et_correo);
        etRFC = findViewById(R.id.et_rfc);
        etCelular = findViewById(R.id.et_celular);
        etContrasenaActual = findViewById(R.id.et_contrasena_actual);
        etNuevaContrasena = findViewById(R.id.et_nueva_contrasena);
        etConfirmarContrasena = findViewById(R.id.et_confirmar_contrasena);
        tvEmail = findViewById(R.id.tv_email);
        btnGuardar = findViewById(R.id.btn_guardar_perfil);
        btnCambiarContrasena = findViewById(R.id.btn_cambiar_contrasena);
        btnCerrarSesion = findViewById(R.id.btn_cerrar_sesion);

        // Cargar datos del usuario desde la sesión
        cargarDatosUsuario();

        btnGuardar.setOnClickListener(v -> guardarPerfil());
        btnCambiarContrasena.setOnClickListener(v -> cambiarContrasena());
        btnCerrarSesion.setOnClickListener(v -> cerrarSesion());
    }

    private void cargarDatosUsuario() {
        String email = sessionManager.getEmail();
        String name = sessionManager.getName();
        String rfc = sessionManager.getRfc();
        String celular = sessionManager.getCelular();

        if (email != null) {
            tvEmail.setText(email);
            etCorreo.setText(email);
        }
        if (name != null) {
            etNombre.setText(name);
        }
        if (rfc != null && !rfc.isEmpty()) {
            etRFC.setText(rfc);
        }
        if (celular != null && !celular.isEmpty()) {
            etCelular.setText(celular);
        }
    }

    private void guardarPerfil() {
        String nombre = etNombre.getText().toString().trim();
        String correo = etCorreo.getText().toString().trim();
        String rfc = etRFC.getText().toString().trim();
        String celular = etCelular.getText().toString().trim();
        String emailActual = sessionManager.getEmail();
        String empleadoId = sessionManager.getId();

        if (nombre.isEmpty() || correo.isEmpty()) {
            Toast.makeText(this, "El nombre y correo son requeridos", Toast.LENGTH_SHORT).show();
            return;
        }

        if (!android.util.Patterns.EMAIL_ADDRESS.matcher(correo).matches()) {
            etCorreo.setError("Correo electrónico inválido");
            etCorreo.requestFocus();
            return;
        }

        if (empleadoId == null || empleadoId.isEmpty()) {
            Toast.makeText(this, "No se encontró tu ID de empleado. Cierra sesión e inicia nuevamente.", Toast.LENGTH_LONG).show();
            return;
        }

        JSONObject jsonBody = new JSONObject();
        try {
            jsonBody.put("nombre_empleado", nombre);
            jsonBody.put("correo_empleado", correo);
            if (!rfc.isEmpty()) {
                jsonBody.put("rfc_empleado", rfc);
            }
            if (!celular.isEmpty()) {
                jsonBody.put("celular_empleado", celular);
            }
        } catch (JSONException e) {
            e.printStackTrace();
            Toast.makeText(this, "Error al preparar datos", Toast.LENGTH_SHORT).show();
            return;
        }

        String url = ApiConfig.API_EMPLEADOS + "/" + empleadoId;

        JsonObjectRequest request = new JsonObjectRequest(Request.Method.PUT, url, jsonBody,
                response -> {
                    try {
                        String message = response.optString("message", "Perfil actualizado con éxito");
                        Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                        if (response.optString("status", "").equals("success")) {
                            // Actualizar sesión con nuevos datos
                            JSONObject empleado = response.optJSONObject("empleado");
                            if (empleado != null) {
                                sessionManager.createLoginSession(
                                    empleado.optString("correo_empleado", correo),
                                    empleado.optString("nombre_empleado", nombre),
                                    empleado.optString("Id_empleado", sessionManager.getId()),
                                    sessionManager.getRole(),
                                    empleado.optString("rfc_empleado", rfc),
                                    empleado.optString("celular_empleado", celular)
                                );
                                cargarDatosUsuario();
                            } else {
                                // Si no viene el objeto empleado, actualizar con los datos que tenemos
                                sessionManager.createLoginSession(
                                    correo,
                                    nombre,
                                    sessionManager.getId(),
                                    sessionManager.getRole(),
                                    rfc,
                                    celular
                                );
                                cargarDatosUsuario();
                            }
                        }
                    } catch (Exception e) {
                        Toast.makeText(this, "Perfil actualizado", Toast.LENGTH_SHORT).show();
                    }
                },
                error -> {
                    String errorMsg = "Error al actualizar perfil";
                    if (error.networkResponse != null) {
                        try {
                            String responseBody = new String(error.networkResponse.data, "utf-8");
                            JSONObject jsonError = new JSONObject(responseBody);
                            errorMsg = jsonError.optString("message", errorMsg);
                        } catch (Exception e) {
                            Log.e("Error", "Error parsing error response", e);
                        }
                    }
                    Toast.makeText(this, errorMsg, Toast.LENGTH_LONG).show();
                });

        requestQueue.add(request);
    }

    private void cambiarContrasena() {
        String contrasenaActual = etContrasenaActual.getText().toString().trim();
        String nuevaContrasena = etNuevaContrasena.getText().toString().trim();
        String confirmarContrasena = etConfirmarContrasena.getText().toString().trim();
        String email = sessionManager.getEmail();

        if (contrasenaActual.isEmpty()) {
            etContrasenaActual.setError("La contraseña actual es requerida");
            etContrasenaActual.requestFocus();
            return;
        }

        if (nuevaContrasena.isEmpty() || nuevaContrasena.length() < 4) {
            etNuevaContrasena.setError("La nueva contraseña debe tener al menos 4 caracteres");
            etNuevaContrasena.requestFocus();
            return;
        }

        if (!nuevaContrasena.equals(confirmarContrasena)) {
            etConfirmarContrasena.setError("Las contraseñas no coinciden");
            etConfirmarContrasena.requestFocus();
            return;
        }

        // Verificar contraseña actual haciendo login
        JSONObject loginBody = new JSONObject();
        try {
            loginBody.put("correo_empleado", email);
            loginBody.put("password", contrasenaActual);
        } catch (JSONException e) {
            e.printStackTrace();
            return;
        }

        JsonObjectRequest loginRequest = new JsonObjectRequest(Request.Method.POST, ApiConfig.API_LOGIN, loginBody,
                response -> {
                    // Si el login es exitoso, la contraseña actual es correcta
                    if (response.optString("status", "").equals("success")) {
                        // Ahora cambiar la contraseña
                        JSONObject cambioBody = new JSONObject();
                        try {
                            cambioBody.put("correo_empleado", email);
                            cambioBody.put("nueva_contrasena", nuevaContrasena);
                        } catch (JSONException e) {
                            e.printStackTrace();
                            return;
                        }

                        JsonObjectRequest cambioRequest = new JsonObjectRequest(Request.Method.POST, ApiConfig.API_CAMBIAR_CONTRASENA, cambioBody,
                                response2 -> {
                                    String message = response2.optString("message", "Contraseña actualizada con éxito");
                                    Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                                    if (response2.optString("status", "").equals("success")) {
                                        // Limpiar campos
                                        etContrasenaActual.setText("");
                                        etNuevaContrasena.setText("");
                                        etConfirmarContrasena.setText("");
                                    }
                                },
                                error -> {
                                    String errorMsg = "Error al cambiar contraseña";
                                    if (error.networkResponse != null) {
                                        try {
                                            String responseBody = new String(error.networkResponse.data, "utf-8");
                                            JSONObject jsonError = new JSONObject(responseBody);
                                            errorMsg = jsonError.optString("message", errorMsg);
                                        } catch (Exception e) {
                                            Log.e("Error", "Error parsing error response", e);
                                        }
                                    }
                                    Toast.makeText(this, errorMsg, Toast.LENGTH_LONG).show();
                                });

                        requestQueue.add(cambioRequest);
                    }
                },
                error -> {
                    Toast.makeText(this, "La contraseña actual es incorrecta", Toast.LENGTH_LONG).show();
                    etContrasenaActual.setError("Contraseña incorrecta");
                    etContrasenaActual.requestFocus();
                });

        requestQueue.add(loginRequest);
    }

    private void cerrarSesion() {
        new AlertDialog.Builder(this)
                .setTitle("Cerrar Sesión")
                .setMessage("¿Estás seguro de que deseas cerrar sesión?")
                .setPositiveButton("Sí", (dialog, which) -> {
                    sessionManager.logout();
                    Intent intent = new Intent(PerfilActivity.this, InicioSesion.class);
                    intent.setFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                    startActivity(intent);
                    finish();
                })
                .setNegativeButton("No", null)
                .show();
    }

    public void volverMenu(View view) {
        finish();
    }
}


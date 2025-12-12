package com.fic.restaurante;

import android.os.Bundle;
import android.util.Log;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Spinner;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class AltaEmpleadoActivity extends AppCompatActivity {

    private EditText etNombre, etCorreo, etRfc, etCelular, etContrasena;
    private Spinner spinnerRol;
    private Button btnRegistrar, btnCancelar;
    private RequestQueue queue;
    private List<String> rolesList = new ArrayList<>();
    private ArrayAdapter<String> rolesAdapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_alta_empleado);

        Toolbar toolbar = findViewById(R.id.toolbar);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            toolbar.setNavigationOnClickListener(v -> finish());
        }

        queue = Volley.newRequestQueue(this);

        etNombre = findViewById(R.id.etNombre);
        etCorreo = findViewById(R.id.etCorreo);
        etRfc = findViewById(R.id.etRfc);
        etCelular = findViewById(R.id.etCelular);
        etContrasena = findViewById(R.id.etContrasena);
        spinnerRol = findViewById(R.id.spinnerRol);
        btnRegistrar = findViewById(R.id.btnRegistrar);
        btnCancelar = findViewById(R.id.btnCancelar);

        rolesAdapter = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, rolesList);
        rolesAdapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerRol.setAdapter(rolesAdapter);

        cargarRoles();

        btnRegistrar.setOnClickListener(v -> registrarEmpleado());
        btnCancelar.setOnClickListener(v -> finish());
    }

    private void cargarRoles() {
        String url = ApiConfig.API_ROLES;

        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, url, null,
                response -> {
                    try {
                        rolesList.clear();
                        rolesList.add("-- Seleccionar --");
                        for (int i = 0; i < response.length(); i++) {
                            JSONObject role = response.getJSONObject(i);
                            rolesList.add(role.getString("name"));
                        }
                        rolesAdapter.notifyDataSetChanged();
                    } catch (JSONException e) {
                        Log.e("Roles", "Error parseando roles", e);
                        Toast.makeText(this, "Error al cargar roles", Toast.LENGTH_SHORT).show();
                    }
                },
                error -> {
                    Log.e("Roles", "Error cargando roles: " + error.getMessage());
                    Toast.makeText(this, "Error al cargar roles. Usando valores por defecto", Toast.LENGTH_SHORT).show();
                    // Valores por defecto si falla
                    rolesList.clear();
                    rolesList.add("-- Seleccionar --");
                    rolesList.add("Administrador");
                    rolesList.add("Cajero");
                    rolesAdapter.notifyDataSetChanged();
                });

        queue.add(request);
    }

    private void registrarEmpleado() {
        String nombre = etNombre.getText().toString().trim();
        String correo = etCorreo.getText().toString().trim();
        String rfc = etRfc.getText().toString().trim();
        String celular = etCelular.getText().toString().trim();
        String contrasena = etContrasena.getText().toString().trim();
        String rol = spinnerRol.getSelectedItem() != null ? spinnerRol.getSelectedItem().toString() : "";

        // Validaciones
        if (nombre.isEmpty()) {
            etNombre.setError("El nombre es requerido");
            etNombre.requestFocus();
            return;
        }

        if (correo.isEmpty() || !android.util.Patterns.EMAIL_ADDRESS.matcher(correo).matches()) {
            etCorreo.setError("Correo electrónico válido requerido");
            etCorreo.requestFocus();
            return;
        }

        if (rfc.isEmpty() || rfc.length() > 13) {
            etRfc.setError("RFC válido requerido (máximo 13 caracteres)");
            etRfc.requestFocus();
            return;
        }

        if (celular.isEmpty()) {
            etCelular.setError("El celular es requerido");
            etCelular.requestFocus();
            return;
        }

        if (contrasena.isEmpty() || contrasena.length() < 4) {
            etContrasena.setError("La contraseña debe tener al menos 4 caracteres");
            etContrasena.requestFocus();
            return;
        }

        if (rol.isEmpty() || rol.equals("-- Seleccionar --")) {
            Toast.makeText(this, "Debe seleccionar un rol", Toast.LENGTH_SHORT).show();
            spinnerRol.requestFocus();
            return;
        }

        String url = ApiConfig.API_EMPLEADOS;

        JSONObject jsonBody = new JSONObject();
        try {
            jsonBody.put("nombre_empleado", nombre);
            jsonBody.put("correo_empleado", correo);
            jsonBody.put("rfc_empleado", rfc);
            jsonBody.put("celular_empleado", celular);
            jsonBody.put("contraseña_empleado", contrasena);
            jsonBody.put("role", rol);
        } catch (JSONException e) {
            e.printStackTrace();
            Toast.makeText(this, "Error al preparar datos", Toast.LENGTH_SHORT).show();
            return;
        }

        btnRegistrar.setEnabled(false);
        btnRegistrar.setText("Registrando...");

        JsonObjectRequest request = new JsonObjectRequest(Request.Method.POST, url, jsonBody,
                response -> {
                    try {
                        String status = response.optString("status", "");
                        String message = response.optString("message", "Empleado registrado con éxito");
                        
                        if (status.equals("success")) {
                            Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                            finish();
                        } else {
                            Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                            btnRegistrar.setEnabled(true);
                            btnRegistrar.setText("Registrar Empleado");
                        }
                    } catch (Exception e) {
                        Log.e("Error", "Error procesando respuesta", e);
                        Toast.makeText(this, "Empleado registrado con éxito", Toast.LENGTH_SHORT).show();
                        finish();
                    }
                },
                error -> {
                    btnRegistrar.setEnabled(true);
                    btnRegistrar.setText("Registrar Empleado");
                    
                    String errorMsg = "Error al registrar empleado";
                    if (error.networkResponse != null) {
                        try {
                            String responseBody = new String(error.networkResponse.data, "utf-8");
                            JSONObject jsonError = new JSONObject(responseBody);
                            errorMsg = jsonError.optString("message", errorMsg);
                            
                            // Si hay errores de validación
                            if (jsonError.has("errors")) {
                                JSONObject errors = jsonError.getJSONObject("errors");
                                StringBuilder errorBuilder = new StringBuilder();
                                JSONArray keys = errors.names();
                                for (int i = 0; i < keys.length(); i++) {
                                    String key = keys.getString(i);
                                    JSONArray fieldErrors = errors.getJSONArray(key);
                                    errorBuilder.append(fieldErrors.getString(0));
                                    if (i < keys.length() - 1) errorBuilder.append("\n");
                                }
                                errorMsg = errorBuilder.toString();
                            }
                        } catch (Exception e) {
                            Log.e("Error", "Error parsing error response", e);
                            if (error.networkResponse.statusCode == 422) {
                                errorMsg = "Error de validación. Verifica los datos ingresados.";
                            }
                        }
                    }
                    Toast.makeText(this, errorMsg, Toast.LENGTH_LONG).show();
                });

        queue.add(request);
    }

}


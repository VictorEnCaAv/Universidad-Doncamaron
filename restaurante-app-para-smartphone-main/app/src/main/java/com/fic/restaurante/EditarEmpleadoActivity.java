package com.fic.restaurante;
import android.os.Bundle;
import android.util.Log;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Spinner;
import android.widget.Toast;
import androidx.appcompat.app.AppCompatActivity;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;
import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;

public class EditarEmpleadoActivity extends AppCompatActivity {

    private EditText etNombre, etCorreo, etRfc, etCelular;
    private Spinner spinnerRol;
    private String empleadoId;
    private String rolActual = "";
    private RequestQueue queue;
    private List<String> rolesList = new ArrayList<>();
    private ArrayAdapter<String> rolesAdapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_editar_empleado);

        etNombre = findViewById(R.id.etNombre);
        etCorreo = findViewById(R.id.etCorreo);
        etRfc = findViewById(R.id.etRfc);
        etCelular = findViewById(R.id.etCelular);
        spinnerRol = findViewById(R.id.spinnerRol);
        Button btnGuardar = findViewById(R.id.btnGuardar);

        queue = Volley.newRequestQueue(this);

        rolesAdapter = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, rolesList);
        rolesAdapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerRol.setAdapter(rolesAdapter);

        // Recibir datos
        Bundle extras = getIntent().getExtras();
        if (extras != null) {
            empleadoId = extras.getString("id");
            etNombre.setText(extras.getString("nombre"));
            etCorreo.setText(extras.getString("correo"));
            etRfc.setText(extras.getString("rfc"));
            etCelular.setText(extras.getString("celular"));
            rolActual = extras.getString("rol", "");
        }

        cargarRoles();
        btnGuardar.setOnClickListener(v -> guardarCambios());
    }

    private void cargarRoles() {
        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, ApiConfig.API_ROLES, null,
                response -> {
                    try {
                        rolesList.clear();
                        rolesList.add("-- Seleccionar --");
                        int selectedIndex = 0;
                        for (int i = 0; i < response.length(); i++) {
                            JSONObject role = response.getJSONObject(i);
                            String roleName = role.getString("name");
                            rolesList.add(roleName);
                            if (roleName.equalsIgnoreCase(rolActual)) {
                                selectedIndex = i + 1;
                            }
                        }
                        rolesAdapter.notifyDataSetChanged();
                        if (selectedIndex > 0) {
                            spinnerRol.setSelection(selectedIndex);
                        }
                    } catch (JSONException e) {
                        Toast.makeText(this, "Error al cargar roles", Toast.LENGTH_SHORT).show();
                    }
                },
                error -> Toast.makeText(this, "Error al cargar roles", Toast.LENGTH_SHORT).show());

        queue.add(request);
    }

    private void guardarCambios() {
        String url = ApiConfig.API_EMPLEADOS + "/" + empleadoId;

        String rolSeleccionado = spinnerRol.getSelectedItem() != null ? spinnerRol.getSelectedItem().toString() : "";
        if (rolSeleccionado.isEmpty() || rolSeleccionado.equals("-- Seleccionar --")) {
            Toast.makeText(this, "Selecciona un rol", Toast.LENGTH_SHORT).show();
            spinnerRol.requestFocus();
            return;
        }

        JSONObject json = new JSONObject();
        try {
            json.put("nombre_empleado", etNombre.getText().toString().trim());
            json.put("correo_empleado", etCorreo.getText().toString().trim());
            json.put("rfc_empleado", etRfc.getText().toString().trim());
            String cel = etCelular.getText().toString().trim();
            if (!cel.isEmpty()) {
                json.put("celular_empleado", cel);
            }
            json.put("role", rolSeleccionado);
        } catch (JSONException e) {
            e.printStackTrace();
        }

        JsonObjectRequest request = new JsonObjectRequest(Request.Method.PUT, url, json,
                response -> {
                    try {
                        String message = response.optString("message", "Empleado actualizado");
                        Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                        if (response.optString("status", "").equals("success")) {
                            finish();
                        }
                    } catch (Exception e) {
                        Toast.makeText(this, "Empleado actualizado", Toast.LENGTH_SHORT).show();
                        finish();
                    }
                },
                error -> {
                    String errorMsg = "Error de conexión";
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
                }
        );

        queue.add(request);
    }
}
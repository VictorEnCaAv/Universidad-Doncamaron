package com.fic.restaurante;

import androidx.appcompat.app.AppCompatActivity;

import android.app.ProgressDialog;
import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Toast;

import com.android.volley.AuthFailureError;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import java.util.HashMap;
import java.util.Map;

public class Altaplatillo extends AppCompatActivity {

    // Declaración de los componentes
    EditText nombre_plati, precio_plati, descripcion_plati ;
    Button b_insertarplati;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.alta_platillo); // Layout vinculado a esta actividad

        // Inicialización de vistas
        nombre_plati = findViewById(R.id.txtnombre_platillo);
        precio_plati = findViewById(R.id.txtprecio_platillo);
        descripcion_plati = findViewById(R.id.txtdescrip_platillo);
        b_insertarplati = findViewById(R.id.btnGrabar);

        // Configuración del botón para insertar datos
        b_insertarplati.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View view) {
                InsertarDatosplatillo();
            }
        });
    }

    public void Menuopciones(View view) {
        Intent Menuopciones = new Intent(this, Menuopciones.class);
        startActivity(Menuopciones);
    }

    public void InsertarDatosplatillo() {
        // Recuperación de datos de los campos de texto
        final String nombre_platillo = nombre_plati.getText().toString().trim();
        final String precio_platillo = precio_plati.getText().toString().trim();
        final String descripcion_platillo = descripcion_plati.getText().toString().trim();

        final ProgressDialog progressDialog = new ProgressDialog(this);
        progressDialog.setMessage("Cargando...");

        // Validación de campos vacíos
        if (nombre_platillo.isEmpty()) {
            Toast.makeText(this, "Ingrese Nombre", Toast.LENGTH_SHORT).show();
            return;
        } else if (precio_platillo.isEmpty()) {
            Toast.makeText(this, "Ingrese Precio", Toast.LENGTH_SHORT).show();
            return;
        } else if (descripcion_platillo.isEmpty()) {
            Toast.makeText(this, "Ingrese Descripcion", Toast.LENGTH_SHORT).show();
            return;
        } else {
            progressDialog.show();

            // URL del servidor
            String url = ApiConfig.API_PLATILLOS;

            // Envío de datos al servidor
            StringRequest request = new StringRequest(Request.Method.POST, url,
                    new Response.Listener<String>() {
                        @Override
                        public void onResponse(String response) {
                            progressDialog.dismiss();
                            try {
                                org.json.JSONObject jsonResponse = new org.json.JSONObject(response);
                                String status = jsonResponse.optString("status", "");
                                String message = jsonResponse.optString("message", "Platillo registrado con éxito.");
                                
                                Toast.makeText(Altaplatillo.this, message, Toast.LENGTH_SHORT).show();
                                if (status.equals("success")) {
                                    startActivity(new Intent(getApplicationContext(), Menuopciones.class));
                                    finish();
                                }
                            } catch (org.json.JSONException e) {
                                Toast.makeText(Altaplatillo.this, "Platillo registrado con éxito.", Toast.LENGTH_SHORT).show();
                                startActivity(new Intent(getApplicationContext(), Menuopciones.class));
                                finish();
                            }
                        }
                    },
                    new Response.ErrorListener() {
                        @Override
                        public void onErrorResponse(VolleyError error) {
                            progressDialog.dismiss();
                            Toast.makeText(Altaplatillo.this, "Error: " + error.getMessage(), Toast.LENGTH_SHORT).show();
                        }
                    }) {
                @Override
                protected Map<String, String> getParams() throws AuthFailureError {
                    Map<String, String> params = new HashMap<>();
                    params.put("nombre_platillo", nombre_platillo);
                    params.put("precio_platillo", precio_platillo);
                    params.put("descripcion_platillo", descripcion_platillo);
                    return params;
                }
            };

            // Añadir la solicitud a la cola de Volley
            RequestQueue requestQueue = Volley.newRequestQueue(Altaplatillo.this);
            requestQueue.add(request);
        }
    }

    @Override
    public void onBackPressed() {
        super.onBackPressed();
        finish();
    }
}
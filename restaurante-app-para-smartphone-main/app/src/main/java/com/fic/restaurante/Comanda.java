package com.fic.restaurante;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import androidx.appcompat.app.AppCompatActivity;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Comanda extends AppCompatActivity {

    private Spinner spinnerPlato, spinnerMesa, spinnerCantidad, spinnerMetodoPago;
    private TextView txtPedidos;
    private List<String> listaPedidos; // Para almacenar los pedidos
    private int mesaSeleccionada;
    private String metodoPagoSeleccionado;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.comanda);

        // Inicializar lista de pedidos y el TextView
        listaPedidos = new ArrayList<>();
        txtPedidos = findViewById(R.id.txt_pedidos);
        txtPedidos.setText("Pedidos acumulados:");

        // Configurar Spinners
        spinnerMesa = findViewById(R.id.spinner_mesa);
        spinnerPlato = findViewById(R.id.spinner_plato);
        spinnerCantidad = findViewById(R.id.spinner_cantidad);
        spinnerMetodoPago = findViewById(R.id.spinner_metodo_pago);

        // Crear una lista de números del 1 al 10 para el spinner de mesas y cantidades
        List<Integer> numeros = new ArrayList<>();
        for (int i = 1; i <= 10; i++) {
            numeros.add(i);
        }
        ArrayAdapter<Integer> adapter = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, numeros);
        adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerMesa.setAdapter(adapter);
        spinnerCantidad.setAdapter(adapter);

        List<String> metodosPago = new ArrayList<>();
        metodosPago.add("Efectivo");
        metodosPago.add("Tarjeta");
        ArrayAdapter<String> adapterPago = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, metodosPago);
        adapterPago.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerMetodoPago.setAdapter(adapterPago);

        cargarPlatillos();

        Button btnAgregarPlatillo = findViewById(R.id.btn_agregar_platillo);
        btnAgregarPlatillo.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                agregarPlatillo();  // Método para agregar el platillo
            }
        });

        Button btnHacerPedidos = findViewById(R.id.btn_tomar_orden);
        btnHacerPedidos.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                tomarOrden(); // Método para guardar la orden
            }
        });
    }

    public void Menuopciones(View view) {
        Intent Menuopciones = new Intent(this, Menuopciones.class);
        startActivity(Menuopciones);
    }

    // Método para cargar los platillos desde la API
    private void cargarPlatillos() {
        RequestQueue queue = Volley.newRequestQueue(Comanda.this);

        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, ApiConfig.API_PLATILLOS, null,
                new Response.Listener<JSONArray>() {
                    @Override
                    public void onResponse(JSONArray response) {
                        List<String> platillos = new ArrayList<>();
                        try {
                            for (int i = 0; i < response.length(); i++) {
                                JSONObject platillo = response.getJSONObject(i);
                                if (platillo.has("id_platillo") && platillo.has("nombre_platillo")) {
                                    String id = platillo.getString("id_platillo");
                                    String nombre = platillo.getString("nombre_platillo");
                                    platillos.add(id + " - " + nombre);
                                }
                            }

                            ArrayAdapter<String> adapterPlatillos = new ArrayAdapter<>(Comanda.this,
                                    android.R.layout.simple_spinner_item, platillos);
                            adapterPlatillos.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
                            spinnerPlato.setAdapter(adapterPlatillos);

                        } catch (JSONException e) {
                            Toast.makeText(Comanda.this, "Error al procesar datos: " + e.getMessage(), Toast.LENGTH_SHORT).show();
                        }
                    }
                },
                new Response.ErrorListener() {
                    @Override
                    public void onErrorResponse(VolleyError error) {
                        Log.e("VolleyError", "Error al conectar: ", error);
                        Toast.makeText(Comanda.this, "Error al conectar: " + error.getLocalizedMessage(), Toast.LENGTH_SHORT).show();
                    }
                });

        queue.add(request);
    }

    // Método para agregar un platillo a la lista de pedidos
    private void agregarPlatillo() {
        String mesa = spinnerMesa.getSelectedItem().toString();
        String platillo = spinnerPlato.getSelectedItem().toString();
        String cantidad = spinnerCantidad.getSelectedItem().toString();

        // Crear una cadena con los datos del platillo seleccionado
        String pedido = "Mesa: " + mesa + " | Platillo: " + platillo + " | Cantidad: " + cantidad;

        // Agregar el platillo a la lista
        listaPedidos.add(pedido);

        // Actualizar el TextView para mostrar los pedidos acumulados
        StringBuilder pedidosMostrar = new StringBuilder("Pedidos acumulados:\n");
        for (String p : listaPedidos) {
            pedidosMostrar.append(p).append("\n");
        }
        txtPedidos.setText(pedidosMostrar.toString());
    }

    // Método para procesar la orden y enviarla al servidor
    // Método para procesar la orden y enviarla al servidor
    private void tomarOrden() {
        mesaSeleccionada = Integer.parseInt(spinnerMesa.getSelectedItem().toString());
        metodoPagoSeleccionado = spinnerMetodoPago.getSelectedItem().toString();

        // Verificar que los valores no estén vacíos
        if (mesaSeleccionada == 0 || listaPedidos.isEmpty()) {
            Toast.makeText(this, "Por favor complete todos los campos", Toast.LENGTH_SHORT).show();
            return;
        }
        // Verificar Paypal

        // Preparar los datos para enviarlos al servidor
        List<String> platillos = new ArrayList<>();
        List<String> cantidades = new ArrayList<>();

        for (String pedido : listaPedidos) {
            String[] partes = pedido.split(" \\| ");
            String platillo = partes[1].split(": ")[1];  // Extraer platillo
            String cantidad = partes[2].split(": ")[1];   // Extraer cantidad

            // Aquí deberías extraer solo el id (se asume que el formato es "id - nombre")
            String platilloId = platillo.split(" - ")[0];  // Extraer solo el ID del platillo
            platillos.add(platilloId); // Usar solo el ID
            cantidades.add(cantidad);  // Cantidad
        }

        // Convertir las listas de platillos y cantidades a JSON
        JSONArray jsonPlatillos = new JSONArray(platillos);
        JSONArray jsonCantidades = new JSONArray(cantidades);

        RequestQueue queue = Volley.newRequestQueue(this);

        // Realizar la solicitud POST usando la API de Laravel
        StringRequest requestOrden = new StringRequest(Request.Method.POST, ApiConfig.API_ORDENES,
                new Response.Listener<String>() {
                    @Override
                    public void onResponse(String response) {
                        Log.d("Response", response);
                        try {
                            JSONObject jsonResponse = new JSONObject(response);
                            String status = jsonResponse.getString("status");
                            if (status.equals("success")) {
                                Toast.makeText(Comanda.this, "Orden procesada exitosamente", Toast.LENGTH_SHORT).show();
                                listaPedidos.clear();
                                txtPedidos.setText("Pedidos acumulados:");
                            } else {
                                String message = jsonResponse.optString("message", "Error al procesar la orden");
                                Toast.makeText(Comanda.this, message, Toast.LENGTH_SHORT).show();
                            }
                        } catch (JSONException e) {
                            Toast.makeText(Comanda.this, "Orden procesada exitosamente", Toast.LENGTH_SHORT).show();
                            listaPedidos.clear();
                            txtPedidos.setText("Pedidos acumulados:");
                        }
                    }
                },
                new Response.ErrorListener() {
                    @Override
                    public void onErrorResponse(VolleyError error) {
                        Log.e("VolleyError", "Error de conexión: ", error);
                        Toast.makeText(Comanda.this, "Error de conexión: " + error.getMessage(), Toast.LENGTH_SHORT).show();
                    }
                }) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                params.put("mesa", String.valueOf(mesaSeleccionada));
                params.put("metodo_pago", metodoPagoSeleccionado);
                params.put("plato_id", jsonPlatillos.toString());
                params.put("cantidad", jsonCantidades.toString());
                return params;
            }
        };

        queue.add(requestOrden);
    }
}
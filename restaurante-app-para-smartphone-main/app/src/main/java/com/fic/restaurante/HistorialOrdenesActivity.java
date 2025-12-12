package com.fic.restaurante;

import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;

public class HistorialOrdenesActivity extends AppCompatActivity {
    
    private RecyclerView recyclerView;
    private OrdenAdapter adapter;
    private List<OrdenItem> ordenesList;
    private RequestQueue requestQueue;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_historial_ordenes);

        recyclerView = findViewById(R.id.recycler_ordenes);
        ordenesList = new ArrayList<>();
        requestQueue = Volley.newRequestQueue(this);

        recyclerView.setLayoutManager(new LinearLayoutManager(this));
        adapter = new OrdenAdapter(ordenesList, this::eliminarOrden);
        recyclerView.setAdapter(adapter);

        cargarOrdenes();
    }

    private void cargarOrdenes() {
        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, ApiConfig.API_ORDENES, null,
                response -> {
                    ordenesList.clear();
                    try {
                        for (int i = 0; i < response.length(); i++) {
                            JSONObject ordenJson = response.getJSONObject(i);
                            OrdenItem orden = new OrdenItem();
                            orden.id = ordenJson.getInt("id_comanda");
                            orden.mesa = ordenJson.getInt("mesa");
                            orden.metodoPago = ordenJson.getString("metodo_pago");
                            orden.total = ordenJson.optDouble("total", 0);
                            orden.fecha = ordenJson.optString("fecha", "");
                            
                            JSONArray detalles = ordenJson.getJSONArray("detalles");
                            orden.detalles = new ArrayList<>();
                            for (int j = 0; j < detalles.length(); j++) {
                                JSONObject detalle = detalles.getJSONObject(j);
                                orden.detalles.add(detalle.getString("cantidad") + "x " + detalle.getString("platillo"));
                            }
                            
                            ordenesList.add(orden);
                        }
                        adapter.notifyDataSetChanged();
                    } catch (JSONException e) {
                        Toast.makeText(HistorialOrdenesActivity.this, "Error al procesar datos", Toast.LENGTH_SHORT).show();
                    }
                },
                error -> {
                    String errorMsg = "Error al cargar órdenes";
                    if (error.networkResponse != null) {
                        int statusCode = error.networkResponse.statusCode;
                        errorMsg = "Error " + statusCode + " al conectar con el servidor";
                    } else if (error.getMessage() != null) {
                        errorMsg = "Error de conexión: " + error.getMessage();
                    }
                    android.util.Log.e("HistorialOrdenes", "Error: " + error.toString());
                    Toast.makeText(HistorialOrdenesActivity.this, errorMsg, Toast.LENGTH_LONG).show();
                });

        requestQueue.add(request);
    }

    private void eliminarOrden(int ordenId, int position) {
        new AlertDialog.Builder(this)
                .setTitle("Confirmar eliminación")
                .setMessage("¿Estás seguro de eliminar esta orden?")
                .setPositiveButton("Eliminar", (dialog, which) -> {
                    String url = ApiConfig.API_ORDENES + "/" + ordenId;
                    StringRequest deleteRequest = new StringRequest(Request.Method.DELETE, url,
                            response -> {
                                ordenesList.remove(position);
                                adapter.notifyItemRemoved(position);
                                Toast.makeText(HistorialOrdenesActivity.this, "Orden eliminada", Toast.LENGTH_SHORT).show();
                            },
                            error -> {
                                String errorMsg = "Error al eliminar orden";
                                if (error.networkResponse != null) {
                                    errorMsg = "Error " + error.networkResponse.statusCode;
                                } else if (error.getMessage() != null) {
                                    errorMsg = error.getMessage();
                                }
                                android.util.Log.e("HistorialOrdenes", "Error eliminando: " + error.toString());
                                Toast.makeText(HistorialOrdenesActivity.this, errorMsg, Toast.LENGTH_LONG).show();
                            });
                    requestQueue.add(deleteRequest);
                })
                .setNegativeButton("Cancelar", null)
                .show();
    }

    public void volverMenu(View view) {
        finish();
    }

    public static class OrdenItem {
        int id;
        int mesa;
        String metodoPago;
        double total;
        String fecha;
        List<String> detalles;
    }
}


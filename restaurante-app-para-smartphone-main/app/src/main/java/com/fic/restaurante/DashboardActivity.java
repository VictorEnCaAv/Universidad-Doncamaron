package com.fic.restaurante;

import android.graphics.Color;
import android.graphics.Typeface;
import android.os.Bundle;
import android.util.Log;
import android.view.Gravity;
import android.view.View;
import android.widget.LinearLayout;
import android.widget.TableLayout;
import android.widget.TableRow;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

public class DashboardActivity extends AppCompatActivity {

    private TextView tvIngresosHoy, tvOrdenesHoy, tvPlatillos, tvEmpleados;
    private LinearLayout layoutTopPlatillos;
    private TableLayout tableUltimasOrdenes;
    private RequestQueue requestQueue;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_dashboard);

        requestQueue = Volley.newRequestQueue(this);

        tvIngresosHoy = findViewById(R.id.tv_ingresos_hoy);
        tvOrdenesHoy = findViewById(R.id.tv_ordenes_hoy);
        tvPlatillos = findViewById(R.id.tv_platillos);
        tvEmpleados = findViewById(R.id.tv_empleados);
        layoutTopPlatillos = findViewById(R.id.layoutTopPlatillos);
        tableUltimasOrdenes = findViewById(R.id.tableUltimasOrdenes);

        cargarDatos();
    }

    private void cargarDatos() {
        // Mostrar valores por defecto mientras carga
        tvIngresosHoy.setText("$0.00");
        tvOrdenesHoy.setText("0");
        tvPlatillos.setText("0");
        tvEmpleados.setText("0");
        
        Log.d("Dashboard", "Cargando datos desde: " + ApiConfig.API_DASHBOARD);
        JsonObjectRequest request = new JsonObjectRequest(Request.Method.GET, ApiConfig.API_DASHBOARD, null,
                response -> {
                    try {
                        Log.d("Dashboard", "Respuesta recibida: " + response.toString());
                        
                        if (response == null) {
                            Log.e("Dashboard", "Respuesta es null");
                            Toast.makeText(this, "No se recibieron datos del servidor", Toast.LENGTH_LONG).show();
                            return;
                        }
                        
                        // Cargar métricas principales con valores por defecto
                        double ingresos = response.optDouble("ingresosHoy", 0.0);
                        int ordenes = response.optInt("totalOrdenesHoy", 0);
                        int platillos = response.optInt("totalPlatillos", 0);
                        int empleados = response.optInt("totalEmpleados", 0);
                        
                        tvIngresosHoy.setText("$" + String.format("%.2f", ingresos));
                        tvOrdenesHoy.setText(String.valueOf(ordenes));
                        tvPlatillos.setText(String.valueOf(platillos));
                        tvEmpleados.setText(String.valueOf(empleados));
                        
                        Log.d("Dashboard", "Métricas cargadas - Ingresos: " + ingresos + ", Ordenes: " + ordenes);

                        // Cargar top platillos
                        if (response.has("topPlatillos") && !response.isNull("topPlatillos")) {
                            JSONArray topPlatillos = response.getJSONArray("topPlatillos");
                            Log.d("Dashboard", "Top platillos encontrados: " + topPlatillos.length());
                            mostrarTopPlatillos(topPlatillos);
                        } else {
                            Log.d("Dashboard", "No hay top platillos en la respuesta");
                            mostrarMensajeVacio(layoutTopPlatillos, "No hay platillos vendidos aún");
                        }

                        // Cargar últimas órdenes
                        if (response.has("ultimasOrdenes") && !response.isNull("ultimasOrdenes")) {
                            JSONArray ultimasOrdenes = response.getJSONArray("ultimasOrdenes");
                            Log.d("Dashboard", "Últimas órdenes encontradas: " + ultimasOrdenes.length());
                            mostrarUltimasOrdenes(ultimasOrdenes);
                        } else {
                            Log.d("Dashboard", "No hay últimas órdenes en la respuesta");
                            mostrarMensajeVacioTabla("No hay órdenes registradas aún");
                        }
                    } catch (JSONException e) {
                        Log.e("Dashboard", "Error procesando datos: " + e.getMessage(), e);
                        Toast.makeText(this, "Error al procesar datos: " + e.getMessage(), Toast.LENGTH_LONG).show();
                    }
                },
                error -> {
                    String errorMsg = "Error al cargar datos del dashboard";
                    if (error.networkResponse != null) {
                        int statusCode = error.networkResponse.statusCode;
                        errorMsg = "Error " + statusCode + " al conectar con el servidor";
                        try {
                            String responseBody = new String(error.networkResponse.data, "utf-8");
                            Log.e("Dashboard", "Error response: " + responseBody);
                        } catch (Exception e) {
                            Log.e("Dashboard", "Error parsing response", e);
                        }
                    } else if (error.getMessage() != null) {
                        errorMsg = "Error de conexión: " + error.getMessage();
                    }
                    Log.e("Dashboard", "Error completo: " + error.toString());
                    Toast.makeText(this, errorMsg, Toast.LENGTH_LONG).show();
                });

        requestQueue.add(request);
    }

    private void mostrarTopPlatillos(JSONArray topPlatillos) {
        layoutTopPlatillos.removeAllViews();

        if (topPlatillos == null || topPlatillos.length() == 0) {
            mostrarMensajeVacio(layoutTopPlatillos, "No hay platillos vendidos aún");
            return;
        }

        try {
            for (int i = 0; i < topPlatillos.length(); i++) {
                JSONObject platillo = topPlatillos.getJSONObject(i);
                String nombre = platillo.optString("nombre", "Sin nombre");
                if (nombre == null || nombre.equals("null") || nombre.isEmpty()) {
                    nombre = "Platillo eliminado";
                }
                int totalVendido = platillo.optInt("total_vendido", 0);

                LinearLayout itemLayout = new LinearLayout(this);
                itemLayout.setOrientation(LinearLayout.HORIZONTAL);
                itemLayout.setPadding(12, 12, 12, 12);
                itemLayout.setGravity(Gravity.CENTER_VERTICAL);

                TextView tvNombre = new TextView(this);
                tvNombre.setText(nombre);
                tvNombre.setTextSize(14);
                tvNombre.setTextColor(Color.parseColor("#1e293b"));
                tvNombre.setLayoutParams(new LinearLayout.LayoutParams(0, LinearLayout.LayoutParams.WRAP_CONTENT, 1.0f));

                TextView tvVendido = new TextView(this);
                tvVendido.setText(totalVendido + " uds");
                tvVendido.setTextSize(12);
                tvVendido.setTextColor(Color.parseColor("#2563eb"));
                tvVendido.setPadding(8, 4, 8, 4);
                tvVendido.setBackgroundColor(Color.parseColor("#eff6ff"));
                tvVendido.setGravity(Gravity.CENTER);

                itemLayout.addView(tvNombre);
                itemLayout.addView(tvVendido);

                if (i < topPlatillos.length() - 1) {
                    View divider = new View(this);
                    divider.setLayoutParams(new LinearLayout.LayoutParams(LinearLayout.LayoutParams.MATCH_PARENT, 1));
                    divider.setBackgroundColor(Color.parseColor("#e2e8f0"));
                    layoutTopPlatillos.addView(divider);
                }

                layoutTopPlatillos.addView(itemLayout);
            }
        } catch (JSONException e) {
            Log.e("Dashboard", "Error top platillos", e);
        }
    }

    private void mostrarUltimasOrdenes(JSONArray ultimasOrdenes) {
        tableUltimasOrdenes.removeAllViews();

        if (ultimasOrdenes == null || ultimasOrdenes.length() == 0) {
            mostrarMensajeVacioTabla("No hay órdenes registradas aún");
            return;
        }

        TableRow headerRow = new TableRow(this);
        headerRow.setBackgroundColor(Color.parseColor("#f8fafc"));

        agregarCeldaHeader(headerRow, "ID");
        agregarCeldaHeader(headerRow, "Mesa");
        agregarCeldaHeader(headerRow, "Total");
        agregarCeldaHeader(headerRow, "Pago");
        agregarCeldaHeader(headerRow, "Hora");

        tableUltimasOrdenes.addView(headerRow);

        try {
            for (int i = 0; i < ultimasOrdenes.length(); i++) {
                JSONObject orden = ultimasOrdenes.getJSONObject(i);
                String id = String.valueOf(orden.optInt("id_comanda", 0));
                String mesa = String.valueOf(orden.optInt("mesa", 0));
                double total = orden.optDouble("total", 0.0);
                String metodoPago = orden.optString("metodo_pago", "N/A");
                String fecha = orden.optString("fecha", "Sin fecha");

                TableRow row = new TableRow(this);
                row.setPadding(0, 8, 0, 8);
                row.setBackgroundColor((i % 2 == 0) ?
                        ContextCompat.getColor(this, android.R.color.white) :
                        0xFFF5F5F5);

                agregarCelda(row, "#" + id, 0.8f);
                agregarCelda(row, mesa, 0.8f);
                agregarCelda(row, "$" + String.format("%.2f", total), 1.0f);
                agregarCelda(row, metodoPago, 1.0f);
                agregarCelda(row, fecha, 0.8f);

                tableUltimasOrdenes.addView(row);
            }
        } catch (JSONException e) {
            Log.e("Dashboard", "Error ultimas ordenes", e);
        }
    }

    private void agregarCeldaHeader(TableRow row, String texto) {
        TextView tv = new TextView(this);
        tv.setText(texto);
        tv.setPadding(10, 10, 10, 10);
        tv.setGravity(Gravity.CENTER);
        tv.setTextSize(12);
        tv.setTextColor(Color.parseColor("#64748b"));
        tv.setTypeface(null, Typeface.BOLD);
        TableRow.LayoutParams params = new TableRow.LayoutParams(0, TableRow.LayoutParams.WRAP_CONTENT, 1.0f);
        tv.setLayoutParams(params);
        row.addView(tv);
    }

    private void agregarCelda(TableRow row, String texto, float peso) {
        TextView tv = new TextView(this);
        tv.setText(texto);
        tv.setPadding(10, 10, 10, 10);
        tv.setGravity(Gravity.CENTER);
        tv.setTextSize(13);
        tv.setTextColor(Color.parseColor("#1e293b"));
        TableRow.LayoutParams params = new TableRow.LayoutParams(0, TableRow.LayoutParams.WRAP_CONTENT, peso);
        tv.setLayoutParams(params);
        row.addView(tv);
    }

    private void mostrarMensajeVacio(LinearLayout layout, String mensaje) {
        layout.removeAllViews();
        TextView tv = new TextView(this);
        tv.setText(mensaje);
        tv.setTextSize(14);
        tv.setTextColor(Color.parseColor("#64748b"));
        tv.setPadding(16, 16, 16, 16);
        tv.setGravity(Gravity.CENTER);
        layout.addView(tv);
    }

    private void mostrarMensajeVacioTabla(String mensaje) {
        tableUltimasOrdenes.removeAllViews();
        TableRow row = new TableRow(this);
        TextView tv = new TextView(this);
        tv.setText(mensaje);
        tv.setTextSize(14);
        tv.setTextColor(Color.parseColor("#64748b"));
        tv.setPadding(16, 16, 16, 16);
        tv.setGravity(Gravity.CENTER);
        TableRow.LayoutParams params = new TableRow.LayoutParams(TableRow.LayoutParams.MATCH_PARENT, TableRow.LayoutParams.WRAP_CONTENT);
        params.span = 5;
        tv.setLayoutParams(params);
        row.addView(tv);
        tableUltimasOrdenes.addView(row);
    }

    public void volverMenu(View view) {
        finish();
    }
}


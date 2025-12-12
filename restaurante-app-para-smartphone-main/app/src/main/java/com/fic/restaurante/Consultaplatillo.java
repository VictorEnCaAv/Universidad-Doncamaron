package com.fic.restaurante;

import android.app.AlertDialog;
import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.Gravity;
import android.widget.Button;
import android.widget.ImageButton;
import android.widget.LinearLayout;
import android.widget.TableLayout;
import android.widget.TableRow;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;
import androidx.core.content.ContextCompat;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONException;
import org.json.JSONObject;

public class Consultaplatillo extends AppCompatActivity {

    private TableLayout tablePlatillos;
    private RequestQueue queue;
    private Button btnAgregarPlatillo;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.consulta_platillos);

        tablePlatillos = findViewById(R.id.tablePlatillos);
        btnAgregarPlatillo = findViewById(R.id.btnAgregarPlatillo);

        Toolbar toolbar = findViewById(R.id.toolbar);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            toolbar.setNavigationOnClickListener(v -> Menuopciones());
        }

        queue = Volley.newRequestQueue(this);
        
        btnAgregarPlatillo.setOnClickListener(v -> {
            Intent intent = new Intent(Consultaplatillo.this, Altaplatillo.class);
            startActivity(intent);
        });
        
        cargarPlatillos();
    }
    @Override
    protected void onResume() {
        super.onResume();
        cargarPlatillos();
    }

    public void Menuopciones() {
        startActivity(new Intent(this, Menuopciones.class));
        finish();
    }

    private void cargarPlatillos() {
        String url = ApiConfig.API_PLATILLOS;
        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, url, null,
                response -> {
                    tablePlatillos.removeAllViews();
                    if (response.length() == 0) {
                        Toast.makeText(this, "No hay platillos registrados", Toast.LENGTH_LONG).show();
                        return;
                    }

                    for (int i = 0; i < response.length(); i++) {
                        try {
                            JSONObject emp = response.getJSONObject(i);
                            String id = emp.getString("id_platillo");
                            String nombre = emp.getString("nombre_platillo");
                            String precio = emp.getString("precio_platillo");
                            String descripcion = emp.getString("descripcion_platillo");

                            agregarFila(id, nombre, precio, descripcion);

                        } catch (JSONException e) {
                            Log.e("JSON", "Error parseando platillo", e);
                        }
                    }
                },
                error -> Toast.makeText(this, "Error de red: " + error.getMessage(), Toast.LENGTH_LONG).show()
        );
        queue.add(request);
    }
    private void eliminarPlatillo(String idPlatillo, String nombrePlatillo) {
        String url = ApiConfig.API_PLATILLOS + "/" + idPlatillo;

        StringRequest request = new StringRequest(Request.Method.DELETE, url,
                response -> {
                    try {
                        JSONObject json = new JSONObject(response);
                        String message = json.optString("message", "Platillo eliminado");
                        Toast.makeText(this, message, Toast.LENGTH_SHORT).show();
                        if (json.optString("status", "").equals("success")) {
                            cargarPlatillos();
                        } else {
                            cargarPlatillos(); // Recargar de todas formas
                        }
                    } catch (JSONException e) {
                        Toast.makeText(this, "Platillo eliminado", Toast.LENGTH_SHORT).show();
                        cargarPlatillos();
                    }
                },
                error -> Toast.makeText(this, "Error de conexión", Toast.LENGTH_LONG).show()
        );
        queue.add(request);
    }

    private void agregarFila(String id, String nombre, String precio, String descripcion) {
        TableRow fila = new TableRow(this);
        fila.setPadding(0, 16, 0, 16);
        fila.setBackgroundColor((tablePlatillos.getChildCount() % 2 == 0) ?
                ContextCompat.getColor(this, android.R.color.white) :
                0xFFF5F5F5);

        agregarCelda(fila, id, 1.0f);
        agregarCelda(fila, nombre, 2.0f);
        agregarCelda(fila, precio, 2.5f);
        agregarCelda(fila, descripcion, 1.5f);


        LinearLayout layoutAcciones = new LinearLayout(this);
        layoutAcciones.setOrientation(LinearLayout.HORIZONTAL);
        layoutAcciones.setGravity(Gravity.CENTER);

        ImageButton btnEdit = new ImageButton(this);
        btnEdit.setImageResource(R.drawable.ic_edit);
        btnEdit.setBackgroundResource(R.drawable.circle_blue);
        btnEdit.setScaleType(ImageButton.ScaleType.FIT_CENTER);
        btnEdit.setPadding(12, 12, 12, 12);

        ImageButton btnDelete = new ImageButton(this);
        btnDelete.setImageResource(R.drawable.ic_delete);
        btnDelete.setBackgroundResource(R.drawable.circle_red);
        btnDelete.setScaleType(ImageButton.ScaleType.FIT_CENTER);
        btnDelete.setPadding(12, 12, 12, 12);

        LinearLayout.LayoutParams params = new LinearLayout.LayoutParams(84, 84);
        params.setMargins(15, 0, 15, 0);
        btnEdit.setLayoutParams(params);
        btnDelete.setLayoutParams(params);

        btnEdit.setOnClickListener(v -> {
            Intent i = new Intent(Consultaplatillo.this, modificar_platillo.class);
            i.putExtra("id", id);
            i.putExtra("nombre", nombre);
            i.putExtra("precio", precio);
            i.putExtra("descripcion", descripcion);
            startActivity(i);
        });

        btnDelete.setOnClickListener(v -> {
            new AlertDialog.Builder(Consultaplatillo.this)
                    .setTitle("Eliminar")
                    .setMessage("¿Eliminar a " + nombre + "?")
                    .setPositiveButton("Sí", (d, w) -> eliminarPlatillo(id, nombre))
                    .setNegativeButton("No", null)
                    .show();
        });

        layoutAcciones.addView(btnEdit);
        layoutAcciones.addView(btnDelete);

        TableRow.LayoutParams lp = new TableRow.LayoutParams(0, TableRow.LayoutParams.MATCH_PARENT, 2.0f);
        lp.gravity = Gravity.CENTER;
        layoutAcciones.setLayoutParams(lp);

        fila.addView(layoutAcciones);
        tablePlatillos.addView(fila);
    }
    private void agregarCelda(TableRow fila, String texto, float peso) {
        TextView tv = new TextView(this);
        tv.setText(texto);
        tv.setPadding(12, 12, 12, 12);
        tv.setGravity(Gravity.CENTER);
        tv.setTextSize(13);
        tv.setSingleLine(true);
        tv.setEllipsize(android.text.TextUtils.TruncateAt.END);

        TableRow.LayoutParams params = new TableRow.LayoutParams(0, TableRow.LayoutParams.MATCH_PARENT, peso);
        params.gravity = Gravity.CENTER;
        tv.setLayoutParams(params);
        fila.addView(tv);
    }






}

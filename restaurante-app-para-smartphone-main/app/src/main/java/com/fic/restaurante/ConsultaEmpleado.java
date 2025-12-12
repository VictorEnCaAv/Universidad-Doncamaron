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

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

public class ConsultaEmpleado extends AppCompatActivity {

    private TableLayout tableEmpleados;
    private RequestQueue queue;
    private Button btnAgregarEmpleado;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_consulta_empleado);

        Toolbar toolbar = findViewById(R.id.toolbar);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            toolbar.setNavigationOnClickListener(v -> Menuopciones());
        }

        tableEmpleados = findViewById(R.id.tableEmpleados);
        btnAgregarEmpleado = findViewById(R.id.btnAgregarEmpleado);
        queue = Volley.newRequestQueue(this);

        btnAgregarEmpleado.setOnClickListener(v -> {
            Intent intent = new Intent(ConsultaEmpleado.this, AltaEmpleadoActivity.class);
            startActivity(intent);
        });

        cargarEmpleados();
    }

    @Override
    protected void onResume() {
        super.onResume();
        cargarEmpleados();
    }

    public void Menuopciones() {
        startActivity(new Intent(this, Menuopciones.class));
        finish();
    }

    private void cargarEmpleados() {
        String url = ApiConfig.API_EMPLEADOS;

        JsonArrayRequest request = new JsonArrayRequest(Request.Method.GET, url, null,
                response -> {
                    tableEmpleados.removeAllViews();
                    if (response.length() == 0) {
                        Toast.makeText(this, "No hay empleados registrados", Toast.LENGTH_LONG).show();
                        return;
                    }

                    for (int i = 0; i < response.length(); i++) {
                        try {
                            JSONObject emp = response.getJSONObject(i);
                            String id = emp.getString("Id_empleado");
                            String nombre = emp.getString("nombre_empleado");
                            String correo = emp.getString("correo_empleado");
                            String rfc = emp.getString("rfc_empleado");
                            String celular = emp.optString("celular_empleado", null);
                            if (celular == null || "null".equals(celular)) celular = "Sin celular";
                            
                            // Obtener rol
                            String rol = "Sin rol";
                            if (emp.has("role")) {
                                rol = emp.optString("role", rol);
                            }

                            agregarFila(id, nombre, correo, rfc, celular, rol);

                        } catch (JSONException e) {
                            Log.e("JSON", "Error parseando empleado", e);
                        }
                    }
                },
                error -> Toast.makeText(this, "Error de red: " + error.getMessage(), Toast.LENGTH_LONG).show()
        );
        queue.add(request);
    }

    private void eliminarEmpleado(String idEmpleado, String nombreEmpleado) {
        String url = ApiConfig.API_EMPLEADOS + "/" + idEmpleado;

        StringRequest request = new StringRequest(Request.Method.DELETE, url,
                response -> {
                    Toast.makeText(this, "Empleado eliminado", Toast.LENGTH_SHORT).show();
                    cargarEmpleados();
                },
                error -> Toast.makeText(this, "Error de conexión", Toast.LENGTH_LONG).show()
        );
        queue.add(request);
    }

    private void agregarFila(String id, String nombre, String correo, String rfc, String celular, String rol) {
        TableRow fila = new TableRow(this);
        fila.setPadding(0, 16, 0, 16);
        fila.setBackgroundColor((tableEmpleados.getChildCount() % 2 == 0) ?
                ContextCompat.getColor(this, android.R.color.white) :
                0xFFF5F5F5);

        agregarCelda(fila, id, 0.8f);
        agregarCelda(fila, nombre, 1.8f);
        agregarCelda(fila, rol, 1.2f);
        agregarCelda(fila, correo, 2.0f);
        agregarCelda(fila, rfc, 1.2f);
        agregarCelda(fila, celular, 1.2f);

        // === ICONOS CENTRADOS Y SIN ESPACIO RARO ===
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

        // Iconos más juntos y bonitos
        LinearLayout.LayoutParams params = new LinearLayout.LayoutParams(84, 84);
        params.setMargins(15, 0, 15, 0);  // ← Antes era 24, ahora 16 → más juntos
        btnEdit.setLayoutParams(params);
        btnDelete.setLayoutParams(params);

        btnEdit.setOnClickListener(v -> {
            Intent i = new Intent(ConsultaEmpleado.this, EditarEmpleadoActivity.class);
            i.putExtra("id", id);
            i.putExtra("nombre", nombre);
            i.putExtra("correo", correo);
            i.putExtra("rfc", rfc);
            i.putExtra("celular", "Sin celular".equals(celular) ? "" : celular);
            i.putExtra("rol", rol);
            startActivity(i);
        });

        btnDelete.setOnClickListener(v -> {
            new AlertDialog.Builder(ConsultaEmpleado.this)
                    .setTitle("Eliminar")
                    .setMessage("¿Eliminar a " + nombre + "?")
                    .setPositiveButton("Sí", (d, w) -> eliminarEmpleado(id, nombre))
                    .setNegativeButton("No", null)
                    .show();
        });

        layoutAcciones.addView(btnEdit);
        layoutAcciones.addView(btnDelete);

        TableRow.LayoutParams lp = new TableRow.LayoutParams(0, TableRow.LayoutParams.MATCH_PARENT, 1.8f);
        lp.gravity = Gravity.CENTER;
        layoutAcciones.setLayoutParams(lp);

        fila.addView(layoutAcciones);
        tableEmpleados.addView(fila);
    }
    private void agregarCelda(TableRow fila, String texto, float peso) {
        TextView tv = new TextView(this);
        tv.setText(texto);
        tv.setPadding(12, 12, 12, 12);
        tv.setGravity(Gravity.CENTER);
        tv.setTextSize(13);
        tv.setSingleLine(true);                    // ← Esto evita que se parta en 2 líneas
        tv.setEllipsize(android.text.TextUtils.TruncateAt.END); // pone "..." si es muy largo

        TableRow.LayoutParams params = new TableRow.LayoutParams(0, TableRow.LayoutParams.MATCH_PARENT, peso);
        params.gravity = Gravity.CENTER;           // ← Centra verticalmente el texto
        tv.setLayoutParams(params);
        fila.addView(tv);
    }
}
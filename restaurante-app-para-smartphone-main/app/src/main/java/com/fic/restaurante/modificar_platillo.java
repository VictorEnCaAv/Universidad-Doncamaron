package com.fic.restaurante;
import android.os.Bundle;
import android.widget.Button;
import android.widget.EditText;
import android.widget.Toast;
import androidx.appcompat.app.AppCompatActivity;
import com.android.volley.Request;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;
import org.json.JSONException;
import org.json.JSONObject;

public class modificar_platillo extends AppCompatActivity {
    private EditText etNombre, etPrecio, etDescripcion;
    private String platilloId;
    private com.android.volley.RequestQueue queue;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_modificar_platillo);

        etNombre = findViewById(R.id.etNombre);
        etPrecio = findViewById(R.id.etPrecio);
        etDescripcion = findViewById(R.id.etDescripcion);
        Button btnGuardar = findViewById(R.id.btnGuardar);

        queue = Volley.newRequestQueue(this);

        // Recibir datos
        Bundle extras = getIntent().getExtras();
        if (extras != null) {
            platilloId = extras.getString("id");
            etNombre.setText(extras.getString("nombre"));
            etPrecio.setText(extras.getString("precio"));
            etDescripcion.setText(extras.getString("descripcion"));
        }

        btnGuardar.setOnClickListener(v -> guardarCambios());
    }
    private void guardarCambios() {
        String url = ApiConfig.API_PLATILLOS + "/" + platilloId;

        JSONObject json = new JSONObject();
        try {
            json.put("nombre_platillo", etNombre.getText().toString().trim());
            json.put("precio_platillo", etPrecio.getText().toString().trim());
            json.put("descripcion_platillo", etDescripcion.getText().toString().trim());
        } catch (JSONException e) {
            e.printStackTrace();
        }

        JsonObjectRequest request = new JsonObjectRequest(Request.Method.PUT, url, json,
                response -> {
                    try {
                        String message = response.optString("message", "Platillo actualizado");
                        Toast.makeText(this, message, Toast.LENGTH_LONG).show();
                        if (response.optString("status", "").equals("success")) {
                            finish();
                        } else {
                            finish(); // Cerrar de todas formas
                        }
                    } catch (Exception e) {
                        Toast.makeText(this, "Platillo actualizado", Toast.LENGTH_SHORT).show();
                        finish();
                    }
                },
                error -> Toast.makeText(this, "Error de conexión", Toast.LENGTH_LONG).show()
        );

        queue.add(request);
    }
}
package com.fic.restaurante;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.TextView;
import android.widget.Toast;
import androidx.appcompat.app.AppCompatActivity;
import androidx.cardview.widget.CardView;

public class Menuopciones extends AppCompatActivity implements View.OnClickListener {

    private CardView cardComanda;
    private CardView cardOrdenes;
    private CardView cardPlatillos;
    private CardView cardEmpleados;
    private CardView cardDashboard;
    private CardView cardInfoRestaurante;
    private CardView cardPerfil;
    private TextView tvWelcome;
    private SessionManager sessionManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.menuopciones);

        sessionManager = new SessionManager(this);
        
        // Verificar si está logueado
        if (!sessionManager.isLoggedIn()) {
            Intent intent = new Intent(this, InicioSesion.class);
            startActivity(intent);
            finish();
            return;
        }

        // Inicializar vistas
        tvWelcome = findViewById(R.id.tv_welcome);
        cardComanda = findViewById(R.id.card_comanda);
        cardOrdenes = findViewById(R.id.card_ordenes);
        cardPlatillos = findViewById(R.id.card_platillos);
        cardEmpleados = findViewById(R.id.card_empleados);
        cardDashboard = findViewById(R.id.card_dashboard);
        cardInfoRestaurante = findViewById(R.id.card_info_restaurante);
        cardPerfil = findViewById(R.id.card_perfil);

        // Configurar bienvenida
        String nombre = sessionManager.getName();
        if (nombre != null && !nombre.isEmpty()) {
            tvWelcome.setText("¡Hola, " + nombre + "! 👋");
        }

        // Mostrar dashboard y empleados solo para administradores
        String role = sessionManager.getRole();
        if (role != null && role.equals("Administrador")) {
            if (cardDashboard != null) {
                cardDashboard.setVisibility(View.VISIBLE);
            }
            if (cardEmpleados != null) {
                cardEmpleados.setVisibility(View.VISIBLE);
            }
        }

        // Configurar listeners
        cardComanda.setOnClickListener(this);
        cardOrdenes.setOnClickListener(this);
        cardPlatillos.setOnClickListener(this);
        cardEmpleados.setOnClickListener(this);
        if (cardDashboard != null) {
            cardDashboard.setOnClickListener(this);
        }
        cardInfoRestaurante.setOnClickListener(this);
        cardPerfil.setOnClickListener(this);
    }

    @Override
    public void onClick(View view) {
        Intent intent = null;
        int id = view.getId();

        if (id == R.id.card_comanda) {
            intent = new Intent(this, Comanda.class);
        } else if (id == R.id.card_ordenes) {
            intent = new Intent(this, HistorialOrdenesActivity.class);
        } else if (id == R.id.card_platillos) {
            intent = new Intent(this, Consultaplatillo.class);
        } else if (id == R.id.card_empleados) {
            intent = new Intent(this, ConsultaEmpleado.class);
        } else if (id == R.id.card_dashboard) {
            intent = new Intent(this, DashboardActivity.class);
        } else if (id == R.id.card_info_restaurante) {
            intent = new Intent(this, Informacion.class);
        } else if (id == R.id.card_perfil) {
            intent = new Intent(this, PerfilActivity.class);
        }

        if (intent != null) {
            startActivity(intent);
        }
    }
}

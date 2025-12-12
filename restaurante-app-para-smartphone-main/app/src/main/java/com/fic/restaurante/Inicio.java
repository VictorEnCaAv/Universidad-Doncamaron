package com.fic.restaurante;

import android.content.Intent;
import android.graphics.Outline;
import android.os.Bundle;
import android.view.View;
import android.view.ViewOutlineProvider;
import android.widget.ImageView;

import androidx.appcompat.app.AppCompatActivity;

public class Inicio extends AppCompatActivity {
    
    private SessionManager sessionManager;
    
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.inicio);
        
        sessionManager = new SessionManager(this);
        
        // Configurar logo circular
        ImageView imgLogo = findViewById(R.id.img_logo);
        if (imgLogo != null) {
            // Configurar outline circular para recortar la imagen
            imgLogo.setOutlineProvider(new ViewOutlineProvider() {
                @Override
                public void getOutline(View view, Outline outline) {
                    outline.setOval(0, 0, view.getWidth(), view.getHeight());
                }
            });
            imgLogo.setClipToOutline(true);
        }
        
        // Si ya está logueado, ir directamente al menú
        if (sessionManager.isLoggedIn()) {
            Intent intent = new Intent(this, Menuopciones.class);
            startActivity(intent);
            finish();
        }
    }
    
    public void iniciosesion(View view) {
        Intent iniciosesion = new Intent(this, InicioSesion.class);
        startActivity(iniciosesion);
    }
}

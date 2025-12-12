package com.fic.restaurante;

import android.content.Context;
import android.content.SharedPreferences;

public class SessionManager {
    private static final String PREF_NAME = "RestauranteSession";
    private static final String KEY_IS_LOGGED_IN = "isLoggedIn";
    private static final String KEY_EMAIL = "email";
    private static final String KEY_NAME = "name";
    private static final String KEY_ID = "id";
    private static final String KEY_ROLE = "role";
    private static final String KEY_RFC = "rfc";
    private static final String KEY_CELULAR = "celular";
    
    private SharedPreferences pref;
    private SharedPreferences.Editor editor;
    private Context context;
    
    public SessionManager(Context context) {
        this.context = context;
        pref = context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
        editor = pref.edit();
    }
    
    public void createLoginSession(String email, String name, String id, String role) {
        createLoginSession(email, name, id, role, "", "");
    }
    
    public void createLoginSession(String email, String name, String id, String role, String rfc, String celular) {
        editor.putBoolean(KEY_IS_LOGGED_IN, true);
        editor.putString(KEY_EMAIL, email);
        editor.putString(KEY_NAME, name);
        editor.putString(KEY_ID, id);
        editor.putString(KEY_ROLE, role);
        editor.putString(KEY_RFC, rfc);
        editor.putString(KEY_CELULAR, celular);
        editor.commit();
    }
    
    public boolean isLoggedIn() {
        return pref.getBoolean(KEY_IS_LOGGED_IN, false);
    }
    
    public String getEmail() {
        return pref.getString(KEY_EMAIL, null);
    }
    
    public String getName() {
        return pref.getString(KEY_NAME, null);
    }
    
    public String getId() {
        return pref.getString(KEY_ID, null);
    }
    
    public String getRole() {
        return pref.getString(KEY_ROLE, null);
    }
    
    public String getRfc() {
        return pref.getString(KEY_RFC, "");
    }
    
    public String getCelular() {
        return pref.getString(KEY_CELULAR, "");
    }
    
    public void logout() {
        editor.clear();
        editor.commit();
    }
}


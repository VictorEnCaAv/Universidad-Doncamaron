package com.fic.restaurante;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.List;

public class OrdenAdapter extends RecyclerView.Adapter<OrdenAdapter.OrdenViewHolder> {
    
    private List<HistorialOrdenesActivity.OrdenItem> ordenes;
    private OnOrdenClickListener listener;

    public interface OnOrdenClickListener {
        void onEliminarClick(int ordenId, int position);
    }

    public OrdenAdapter(List<HistorialOrdenesActivity.OrdenItem> ordenes, OnOrdenClickListener listener) {
        this.ordenes = ordenes;
        this.listener = listener;
    }

    @NonNull
    @Override
    public OrdenViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(parent.getContext())
                .inflate(R.layout.item_orden, parent, false);
        return new OrdenViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull OrdenViewHolder holder, int position) {
        HistorialOrdenesActivity.OrdenItem orden = ordenes.get(position);
        holder.tvId.setText("#" + orden.id);
        holder.tvMesa.setText("Mesa: " + orden.mesa);
        holder.tvTotal.setText("$" + String.format("%.2f", orden.total));
        holder.tvMetodoPago.setText(orden.metodoPago);
        holder.tvFecha.setText(orden.fecha);
        
        StringBuilder detallesText = new StringBuilder();
        if (orden.detalles != null) {
            for (String detalle : orden.detalles) {
                detallesText.append(detalle).append("\n");
            }
        }
        holder.tvDetalles.setText(detallesText.toString());
        
        holder.btnEliminar.setOnClickListener(v -> {
            if (listener != null) {
                listener.onEliminarClick(orden.id, position);
            }
        });
    }

    @Override
    public int getItemCount() {
        return ordenes.size();
    }

    static class OrdenViewHolder extends RecyclerView.ViewHolder {
        TextView tvId, tvMesa, tvTotal, tvMetodoPago, tvFecha, tvDetalles;
        TextView btnEliminar;

        public OrdenViewHolder(@NonNull View itemView) {
            super(itemView);
            tvId = itemView.findViewById(R.id.tv_orden_id);
            tvMesa = itemView.findViewById(R.id.tv_orden_mesa);
            tvTotal = itemView.findViewById(R.id.tv_orden_total);
            tvMetodoPago = itemView.findViewById(R.id.tv_orden_metodo_pago);
            tvFecha = itemView.findViewById(R.id.tv_orden_fecha);
            tvDetalles = itemView.findViewById(R.id.tv_orden_detalles);
            btnEliminar = itemView.findViewById(R.id.btn_eliminar_orden);
        }
    }
}


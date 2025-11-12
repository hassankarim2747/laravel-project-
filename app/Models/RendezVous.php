<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    public function up()
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medecin_id');
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('disponibilite_id')->nullable();
            $table->date('date');
            $table->time('heure');
            $table->enum('statut', ['programmé', 'annulé', 'terminé'])->default('programmé');
            $table->foreign('medecin_id')->references('id')->on('medecins')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->foreign('disponibilite_id')->references('id')->on('disponibilites')->onDelete('set null');
            $table->timestamps();
        });
    }
    
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfiguracionSucursalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('configuracion_sucursal', function (Blueprint $table) {
            $table->id();
            $table->integer('sucursal_id')->unique();

            // Paleta de colores de la aplicación
            $table->string('color_primario', 20)->default('#15c5b8');
            $table->string('color_primario_hover', 20)->default('#10978d');
            $table->string('color_secundario', 20)->default('#e11d8e');
            $table->string('color_exito', 20)->default('#8bc34a');
            $table->string('color_sidebar', 20)->default('#ffffff');
            $table->string('color_sidebar_texto', 20)->default('#212121');
            $table->string('color_navbar_texto', 20)->default('#ffffff');

            // Logos de la aplicación (rutas relativas dentro de public/)
            $table->string('logo_app', 255)->nullable();
            $table->string('logo_icono', 255)->nullable();
            $table->string('logo_papeleria', 255)->nullable();

            // Logos / membretes de papelería impresa (rutas relativas dentro de public/)
            $table->string('papeleria_receta', 255)->nullable();
            $table->string('papeleria_receta_old', 255)->nullable();
            $table->string('papeleria_certificado', 255)->nullable();
            $table->string('papeleria_constancia', 255)->nullable();
            $table->string('papeleria_referencia', 255)->nullable();
            $table->string('papeleria_orden_lab', 255)->nullable();
            $table->string('papeleria_orden_estudio', 255)->nullable();

            $table->timestamps();

            $table->foreign('sucursal_id')
                ->references('id')
                ->on('sucursal')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('configuracion_sucursal');
    }
}

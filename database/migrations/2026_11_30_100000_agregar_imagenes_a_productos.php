<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Imágenes de ejemplo para cada producto (los créditos de las fotos están en public/productos del front)
        $imagenes = [
            'Hierro Angulo 1 x 1/8 (Barra 6m)' => 'https://metalpoint-front.vercel.app/productos/angulo.svg',
            'Caño Estructural Cuadrado 40x40 (Espesor 1.6mm)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8d/GI_Hollow.20161129_070225.jpg/500px-GI_Hollow.20161129_070225.jpg',
            'Disco de Corte Flap 4.5 pulgadas' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/4e/Flexible_Flap_Disc_D100mm.jpg/500px-Flexible_Flap_Disc_D100mm.jpg',
            'Electrodos Punta Azul 6013 (Kilo)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8f/Types_of_welding_electrode.jpg/500px-Types_of_welding_electrode.jpg',
            'Canasto de Basura Estándar para Vereda' => 'https://metalpoint-front.vercel.app/productos/canasto.svg',
            'Hierro ángulo 1 1/4 x 1/8 (barra 6m)' => 'https://metalpoint-front.vercel.app/productos/angulo.svg',
            'Hierro ángulo 2 x 3/16 (barra 6m)' => 'https://metalpoint-front.vercel.app/productos/angulo.svg',
            'Caño estructural rectangular 60x40 esp. 2mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8d/GI_Hollow.20161129_070225.jpg/500px-GI_Hollow.20161129_070225.jpg',
            'Caño estructural redondo 1 1/2" esp. 1.6mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/09/Steel_pipe.jpg/500px-Steel_pipe.jpg',
            'Caño estructural cuadrado 20x20 esp. 1.25mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8d/GI_Hollow.20161129_070225.jpg/500px-GI_Hollow.20161129_070225.jpg',
            'Hierro redondo liso 8mm (barra 12m)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a4/Otrep-5.jpg/500px-Otrep-5.jpg',
            'Hierro aletado ADN 10mm (barra 12m)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/59/A_bunch_of_rebar_up_close.jpg/500px-A_bunch_of_rebar_up_close.jpg',
            'Hierro aletado ADN 12mm (barra 12m)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/fe/A_bunch_of_rebar.jpg/500px-A_bunch_of_rebar.jpg',
            'Planchuela 1 1/4 x 1/8 (barra 6m)' => 'https://metalpoint-front.vercel.app/productos/planchuela.svg',
            'Planchuela 2 x 1/4 (barra 6m)' => 'https://metalpoint-front.vercel.app/productos/planchuela.svg',
            'Disco de corte 115 x 1.0mm para inoxidable' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/aa/Winkelschleifer_Trennscheibe_Metall.jpg/500px-Winkelschleifer_Trennscheibe_Metall.jpg',
            'Disco de corte 180 x 1.6mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e2/Cutter_disc%28saw%29.jpg/500px-Cutter_disc%28saw%29.jpg',
            'Disco de corte 230 x 2.0mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e2/Cutter_disc%28saw%29.jpg/500px-Cutter_disc%28saw%29.jpg',
            'Disco flap 115mm grano 60' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/36/Klingspor_SMT324_flap_disc_1.jpg/500px-Klingspor_SMT324_flap_disc_1.jpg',
            'Cepillo de alambre copa 75mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/67/Staalbostels_Roterend.JPG/500px-Staalbostels_Roterend.JPG',
            'Lija al agua grano 120 (pliego)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/17/Wet_n_Dry_Paper.jpg/500px-Wet_n_Dry_Paper.jpg',
            'Electrodos 7018 bajo hidrógeno 3.25mm (kilo)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8f/Types_of_welding_electrode.jpg/500px-Types_of_welding_electrode.jpg',
            'Electrodos 6013 2.5mm (kilo)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7d/KWO_Elektroden_f%C3%BCr_Verbindungsschwei%C3%9Fen.jpg/500px-KWO_Elektroden_f%C3%BCr_Verbindungsschwei%C3%9Fen.jpg',
            'Alambre MIG ER70S-6 0.8mm (rollo 5kg)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/09/Wire_electrode_CRAFTOMAT_0.6_mm_for_welding.jpg/500px-Wire_electrode_CRAFTOMAT_0.6_mm_for_welding.jpg',
            'Alambre tubular sin gas 0.9mm (rollo 1kg)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/09/Wire_electrode_CRAFTOMAT_0.6_mm_for_welding.jpg/500px-Wire_electrode_CRAFTOMAT_0.6_mm_for_welding.jpg',
            'Careta fotosensible automática' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f6/Aa_arcweldinghelmet_00.jpg/500px-Aa_arcweldinghelmet_00.jpg',
            'Guantes de soldador de descarne (par)' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3f/Gloves_DSC_1987.jpg/500px-Gloves_DSC_1987.jpg',
            'Kit soldador inicial: careta, guantes y pinza masa' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e3/Welding_mask.jpg/500px-Welding_mask.jpg',
            'Pack 10 discos de corte 115mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/aa/Winkelschleifer_Trennscheibe_Metall.jpg/500px-Winkelschleifer_Trennscheibe_Metall.jpg',
            'Canasto de residuos doble con tapa' => 'https://metalpoint-front.vercel.app/productos/canasto-doble.svg',
            'Reja de seguridad para ventana 100x110' => 'https://upload.wikimedia.org/wikipedia/commons/c/c1/New_bars_and_finished_window_frame_%284c4a5f98-109a-44cd-a6d6-78abe8d6d8d2%29.jpg',
            'Hoja de portón batiente 1.00 x 2.00' => 'https://metalpoint-front.vercel.app/productos/porton.svg',
            'Chapa lisa laminada en frío 1.25mm (1 x 2m)' => 'https://metalpoint-front.vercel.app/productos/chapa-lisa.svg',
            'Chapa lisa galvanizada 0.5mm' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/03/Galvanized_surface.jpg/500px-Galvanized_surface.jpg',
            'Chapa acanalada galvanizada C25' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c5/Clay_-_Preview_-_Corrugated_Iron_02_%28Jandre_van_Heerden_via_Poly_Haven%29.webp/500px-Clay_-_Preview_-_Corrugated_Iron_02_%28Jandre_van_Heerden_via_Poly_Haven%29.webp',
            'Metal desplegado mediano 1 x 2m' => 'https://metalpoint-front.vercel.app/productos/metal-desplegado.svg',
            'Amoladora angular 115mm 850W' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/00/Gerinda_tangan.jpg/500px-Gerinda_tangan.jpg',
            'Amoladora angular 230mm 2200W' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b0/Ridgid_R1000_unloaded.jpg/500px-Ridgid_R1000_unloaded.jpg',
            'Soldadora inverter 200A' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/44/Soldadora_inverter_L%C3%BCsqtoff_Iron-140_%281%29.jpg/500px-Soldadora_inverter_L%C3%BCsqtoff_Iron-140_%281%29.jpg',
            'Soldadora MIG sin gas 140A' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e7/Sva%C5%99e%C4%8D.jpg/500px-Sva%C5%99e%C4%8D.jpg',
            'Taladro percutor 13mm 750W' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/ba/%D7%9E%D7%A7%D7%93%D7%97%D7%94_BOSCH_700_W.jpg/500px-%D7%9E%D7%A7%D7%93%D7%97%D7%94_BOSCH_700_W.jpg',
        ];

        foreach ($imagenes as $nombre => $url) {
            // Solo si no tiene imagen o tiene una de las viejas, así no se pisa una que haya subido el administrador
            DB::table('productos')
                ->where('nombre', $nombre)
                ->where(function ($q) {
                    $q->whereNull('imagen_url')
                      ->orWhere('imagen_url', 'like', 'https://images.unsplash.com/%');
                })
                ->update(['imagen_url' => $url]);
        }
    }

    public function down(): void
    {
        // Son solo datos de ejemplo, no hay nada que deshacer
    }
};

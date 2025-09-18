<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipo;

class EquiposSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
            //ejemplo de 7 equipos -- torneo número 1
            ['torneo_id' => 1, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 1, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 1, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 1, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 1, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 1, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 1, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],
            
            //ejemplo de 14 equipos -- torneo número 2
            ['torneo_id' => 2, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 2, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 2, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 2, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 2, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 2, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],

            ['torneo_id' => 3, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 3, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 3, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 3, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            

            //ejemplo de 28 equipos -- torneo número 4
            ['torneo_id' => 4, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 4, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 4, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 4, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 4, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 4, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 4, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],

            ['torneo_id' => 5, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 5, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 5, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 5, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 5, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 5, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],

            //ejemplo de 18 equipos -- torneo número 6
            ['torneo_id' => 6, 'nombre_equipo' => 'Club Santos', 'fundacion_equipo' => 2001, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Pumas UNAM', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Blanco y Negro'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Club América', 'fundacion_equipo' => 2011, 'uniforme_equipo' => 'Verde'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Club Tigres', 'fundacion_equipo' => 2012, 'uniforme_equipo' => 'Azul'], 
            ['torneo_id' => 6, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 6, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 6, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Real Madrid', 'fundacion_equipo' => 2000, 'uniforme_equipo' => 'Verde y Blanco'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 6, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 6, 'nombre_equipo' => 'Barcelona', 'fundacion_equipo' => 1991, 'uniforme_equipo' => 'Negro'],  
            ['torneo_id' => 6, 'nombre_equipo' => 'Milan FC', 'fundacion_equipo' => 2021, 'uniforme_equipo' => 'Verde y Negro'],   
            ['torneo_id' => 6, 'nombre_equipo' => 'Bayern Munich', 'fundacion_equipo' => 2018, 'uniforme_equipo' => 'Blanco'],
            ['torneo_id' => 6, 'nombre_equipo' => 'Monterrey FC', 'fundacion_equipo' => 2003, 'uniforme_equipo' => 'Azul'], 
            
        ];

        foreach ($equipos as $equipo) {
            Equipo::create($equipo);
        }
    }
}

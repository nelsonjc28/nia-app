<?php

namespace Database\Seeders;

use App\Models\User;
use Exception;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $usersArr =  [
            [

                "fname" => "Admin",
                "lname" => "BackOffice",
                "mobile" => "555 444 333",
                "email" => "admin@admin.com",
                "gender_id" => 1,
                "state_id" => 1,
                "role_id" => 1,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Jaquelin",
                "lname" => "Kalach",
                "mobile" => "5529223320",
                "email" => "admin@niaschool.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 1,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Jaquelin",
                "lname" => "Kalach",
                "mobile" => "5520223320",
                "email" => "jaquekalach@niaschool.com",
                "gender_id" => 1,
                "state_id" => 1,
                "role_id" => 2,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Jaquelin",
                "lname" => "Kalach",
                "email" => "jaquekalach@gmail.com",
                "gender_id" => 2,
                "state_id" => 1,
                "role_id" => 3,
                "password" => bcrypt('123456')

            ],
            [
                "fname" => "Info",
                "lname" => "Nia School",
                "mobile" => "5555555555",
                "email" => "info@niaschool.com",
                "gender_id" => 1,
                "state_id" => 1,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [
                "fname" => "Deborah",
                "lname" => "Zaga",
                "email" => "deborahzaga@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [
                "fname" => "Ana Rosella",
                "lname" => "Valenzuela Gomez",
                "mobile" => "6531159579",
                "email" => "anarosella.valenzuela@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [
                "fname" => "Rebecca",
                "lname" => "Michan",
                "email" => "rmichan88@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [
                "fname" => "Cecilia",
                "lname" => "Rivero",
                "email" => "cecilia.rivero.creixell@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [
                "fname" => "Mónica",
                "lname" => "Azpiazu",
                "email" => "m_azpiazu@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Elisa",
                "lname" => "Punsky",
                "email" => "elisa.punsky@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Marianne",
                "lname" => "Cedeño",
                "email" => "hmcr1912@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Patricia",
                "lname" => "Villar",
                "email" => "patriciavillar67@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Jaqueline",
                "lname" => "Mejia Espinosa",
                "mobile" => "55555555",
                "email" => "jackie0680@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Leticia",
                "lname" => "Aguilar",
                "email" => "aguilar_1410@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Mariana",
                "lname" => "Tenorio",
                "email" => "mariana21410@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Ines",
                "lname" => "Almeida",
                "email" => "ines.almeida1234@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Cynthia",
                "lname" => "Sasson",
                "email" => "cynthiasassont@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Bárbara",
                "lname" => "Vázquez Martínez",
                "email" => "barbaravazmar@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Dan",
                "lname" => "Haua",
                "email" => "Dannhaua@outlook.com",
                "state_id" => 1,
                "gender_id" => 1,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Brenda",
                "lname" => "Stern",
                "email" => "brenda.stern16@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Linda",
                "lname" => "Guakil Kleiman",
                "email" => "lindaguakil@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Michelle",
                "lname" => "Stolkin",
                "email" => "stolkinm@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Irene",
                "lname" => "Romero",
                "email" => "ire_ne.beat@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [

                "fname" => "Ivonne",
                "lname" => "Jardon",
                "email" => "ivonnejardon97@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Aviva",
                "lname" => "Paz",
                "email" => "avivashaka@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Fabiola",
                "lname" => "Cifrián",
                "email" => "fabiolacifrian@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Elsa",
                "lname" => "Ladrón de Guevara",
                "mobile" => "5538530540",
                "email" => "elsa@elsagus.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)

            ],
            [

                "fname" => "Andrea",
                "lname" => "Lara",
                "email" => "andrea.orozco@789.mx",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Quineretd",
                "lname" => "Martínez",
                "email" => "Martinezquineretd@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "nelson",
                "lname" => "castillo",
                "email" => "nelson.castillo@789.mx",
                "state_id" => 1,
                "gender_id" => 1,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Brenda",
                "lname" => "Stern",
                "email" => "brenda@charles.com.mx",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "liat",
                "lname" => "sheinberg",
                "email" => "liatsheinberg@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Silvia",
                "lname" => "Zabicky",
                "email" => "silviazabicky@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Patricia",
                "lname" => "Maass",
                "email" => "patriciamaass@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Sandra",
                "lname" => "Carbajal Gomez",
                "email" => "sacago25@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Darly",
                "lname" => "Perez",
                "email" => "darlyperez2005@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Camila",
                "lname" => "Cervantes",
                "email" => "camcervantes@icloud.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Ana Karen",
                "lname" => "Tapía Lòpez",
                "email" => "karen.tapia160790@gmial.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Karen",
                "lname" => "Tapía",
                "email" => "karen.tapi160790@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Ana karen",
                "lname" => "Tapía lopez",
                "email" => "karen.tapia160790@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "C",
                "lname" => "V",
                "email" => "cris080@hotmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Lorna",
                "lname" => "Quevedo",
                "email" => "lorna_quevedo@hotmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Clara",
                "lname" => "Shueke",
                "email" => "CLARSHUEK@HOTMAIL.COM",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [
                "fname" => "Beatriz",
                "lname" => "Guzmán Cortes",
                "email" => "betyguco@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "FERNANDO",
                "lname" => "HERNANDEZ",
                "email" => "fernando.hernandez@tigears.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "karen",
                "lname" => "tapia",
                "email" => "karen.tapia160790@gmai.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Ana Karen",
                "lname" => "Tapìa Lòpez",
                "email" => "karen.tapia160790@gmail.comm",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "vicky",
                "lname" => "smeke",
                "email" => "vicky.smeke@789.mx",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
            ],
            /* [
                "fname" => "Janet Arely",
                "lname" => "Serrano",
                "email" => "are.06e@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ], */
            /* [
                "fname" => "Miranda",
                "lname" => "Cervantes",
                "mobile" => "5555555555",
                "email" => "mirandacerflo@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ], */
            /* [
                "fname" => "Karen",
                "lname" => "Jafif",
                "email" => "karenjafif@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ], */
            /* [
                "fname" => "Jerusalem",
                "lname" => "Del Bosque Rodriguez",
                "mobile" => "admin@admin.com",
                "email" => "jerudbr@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ], */
            [
                "fname" => "Gabriela",
                "lname" => "Herrera",
                "email" => "gabrielahespinosa@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "nelson",
                "lname" => "castillo",
                "mobile" => "12346578",
                "email" => "nelsonjcastillos96@gmail.com",
                "state_id" => 1,
                "gender_id" => 1,
                "role_id" => 3,
            ],
            [
                "fname" => "Linda INSTRUCTOR",
                "lname" => "Guakil",
                "mobile" => "5530096126",
                "email" => "guakillinda@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 2,
            ],
            [
                "fname" => "Cris ADMIN",
                "lname" => "Villalba",
                "mobile" => "55555555",
                "email" => "ululato@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 1,
            ],
            [
                "fname" => "Maru",
                "lname" => "Zamora",
                "email" => "met8@hotmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Cris INSTRUCTOR",
                "lname" => "Villalba",
                "email" => "chiocciare@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 2,
            ],
            [
                "fname" => "jimena",
                "lname" => "rivera",
                "email" => "riverajimena056@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Guadalupe",
                "lname" => "Reyes",
                "mobile" => "55555555",
                "email" => "gpereyesv@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,
            ],
            [
                "fname" => "Paloma",
                "lname" => "Gómez Puente",
                "email" => "gomezpuentepalomam@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "MARINA ISABEL",
                "lname" => "HUERTA SANCHEZ",
                "email" => "mihuertas@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Ana Karen",
                "lname" => "Vazquez",
                "email" => "ana964126@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,

            ],
            [
                "fname" => "Janet Arely",
                "lname" => "Serrano",
                "email" => "are.06e@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Miranda",
                "lname" => "Cervantes",
                "mobile" => "5555555555",
                "email" => "mirandacerflo@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Karen",
                "lname" => "Jafif",
                "mobile" => "admin@admin.com",
                "email" => "karenjafif@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Jerusalem",
                "lname" => "Del Bosque Rodriguez",
                "mobile" => "admin@admin.com",
                "email" => "jerudbr@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,

            ],
            [
                "fname" => "Gabriela",
                "lname" => "Herrera",
                "email" => "gabrielahespinosa@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "nelson",
                "lname" => "castillo",
                "mobile" => "12346578",
                "email" => "nelsonjcastillos96@gmail.com",
                "state_id" => 1,
                "gender_id" => 1,
                "role_id" => 3,
            ],
            [
                "fname" => "Linda INSTRUCTOR",
                "lname" => "Guakil",
                "mobile" => "5530096126",
                "email" => "guakillinda@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 2,
            ],
            [
                "fname" => "Cris ADMIN",
                "lname" => "Villalba",
                "mobile" => "55555555",
                "email" => "ululato@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 1,
            ],
            [
                "fname" => "Maru",
                "lname" => "Zamora",
                "email" => "met8@hotmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Cris INSTRUCTOR",
                "lname" => "Villalba",
                "email" => "chiocciare@gmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 2,
            ],
            [

                "fname" => "jimena",
                "lname" => "rivera",
                "email" => "riverajimena056@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [

                "fname" => "Guadalupe",
                "lname" => "Reyes",
                "mobile" => "55555555",
                "email" => "gpereyesv@hotmail.com",
                "state_id" => 1,
                "gender_id" => 2,
                "role_id" => 3,

            ],
            [
                "fname" => "Paloma",
                "lname" => "Gómez Puente",
                "email" => "gomezpuentepalomam@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "MARINA ISABEL",
                "lname" => "HUERTA SANCHEZ",
                "email" => "mihuertas@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ],
            [
                "fname" => "Ana Karen",
                "lname" => "Vazquez",
                "email" => "ana964126@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,

            ],
            [

                "fname" => "Maira",
                "lname" => "De la peña Pérez",



                "email" => "mairadep@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "Karla",
                "lname" => "Segura",



                "email" => "kaseta2001@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Reina",
                "lname" => "Brzezinski",



                "email" => "reinab2323@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Norma",
                "lname" => "Martínez",



                "email" => "normams2803@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Rosy",
                "lname" => "Mizrahi",



                "email" => "mizrosy77@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Fernanda",
                "lname" => "Amaya herrera",



                "email" => "lor8628herrera@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "MAYTE",
                "lname" => "YSASI",



                "email" => "mayteysasimtz@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Patricia",
                "lname" => "Garcia Ruiz",



                "email" => "patygarciar2@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Michelle",
                "lname" => "Vinay",



                "email" => "michellevinay@mac.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Leticia",
                "lname" => "Jaimes Zagal",



                "email" => "ljaimeslety22@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Leticia",
                "lname" => "Jaimes",



                "email" => "ljaimeslety222@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Angeles",
                "lname" => "San Juan",



                "email" => "ansanjuanm@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Marlene",
                "lname" => "Reyeros",



                "email" => "marlen2015_@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Julieta",
                "lname" => "Lima",



                "email" => "cjulietalimap@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Mayela Fernanda",
                "lname" => "García Contreras",



                "email" => "mfgc2291@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "Adriana",
                "lname" => "Orta Solano",



                "email" => "adrivale_0523@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Victoria",
                "lname" => "Dana",



                "email" => "danaavicky@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Andrea",
                "lname" => "Viveros",



                "email" => "viverosan@asf.edu.mx",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Lia",
                "lname" => "Berman",



                "email" => "liliaberman@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Miriam",
                "lname" => "Askenazi",



                "email" => "miriamaskenazi05@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "Maribel",
                "lname" => "Gómez de León",



                "email" => "maribelgl10@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Patricia",
                "lname" => "Monroy",



                "email" => "patymonroy500@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Denisse",
                "lname" => "Yakin",



                "email" => "denisseyakin@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Isabel",
                "lname" => "Velasco",



                "email" => "isabel.vt12@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Mariana",
                "lname" => "Arteaga Hernandez",



                "email" => "mariana.art@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "DOLORES PATRICIA",
                "lname" => "GONZALEZ CASAS",



                "email" => "PATRICIAGLEZCASA@GMAIL.COM",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Michelle",
                "lname" => "Sitton Frid",



                "email" => "msitton13@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "anayeli",
                "lname" => "ramirez cuevas",



                "email" => "ramirezcuevasanayeli90@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "MARCELA",
                "lname" => "ALEJANDRI",



                "email" => "alejandrimarcela22@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "DOLORES PATRICIA",
                "lname" => "GONZALEZ CASAS",



                "email" => "patriciaglezcasas@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "Danna",
                "lname" => "Aguilar",



                "email" => "bluewolf626@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Lorena",
                "lname" => "Lian Salman",



                "email" => "lianlorena73@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [
                "fname" => "Lizette",
                "lname" => "Lombrozo Mechulan",



                "email" => "lizettelome@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Paulina",
                "lname" => "Martinez",



                "email" => "paulinamartinez852@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "karen",
                "lname" => "tapia lopez",



                "email" => "karen.tapia160790@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Mariana",
                "lname" => "Rico",



                "email" => "mariana.ricod@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Teresa",
                "lname" => "Sitton",



                "email" => "teresittonch@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Regina",
                "lname" => "Godoy",



                "email" => "regodoyd@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Lucia",
                "lname" => "Fuentevilla",



                "email" => "lufuentevilla@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Daniela",
                "lname" => "Viveros",



                "email" => "danvivti@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Bea",
                "lname" => "Fink",



                "email" => "alpan@prodigy.net.mx",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Katherine Katiusca",
                "lname" => "Jiménez farias",



                "email" => "katherinekatiuscajimene5308@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "Ana Gabriela",
                "lname" => "Montes",



                "email" => "agkitty77@hotmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,


            ],
            [
                "fname" => "SONIA",
                "lname" => "RODRIGUEZ",



                "email" => "soonia.rm@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,
            ],
            [

                "fname" => "MARTHA",
                "lname" => "ARMENGOL",



                "email" => "marthaarmengol89@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Beatriz",
                "lname" => "Morfin",



                "email" => "beatrizmorfiny@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Lucy",
                "lname" => "Kalach",



                "email" => "lucykalach@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Mónica",
                "lname" => "De Teresa",



                "email" => "deteresamonica@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Luciana",
                "lname" => "Garcia de Jalon",



                "email" => "lucygarciadejalon1@gmail.com",



                "state_id" => 1,

                "gender_id" => 3,


                "role_id" => 3,

            ],
            [

                "fname" => "Ariadna Leticia",
                "lname" => "Mondragón Pérez",



                "email" => "arimonnd31@gmail.com",

                "state_id" => 1,

                "gender_id" => 3,

                "role_id" => 3,
            ],
            [

                "fname" => "Patricia",
                "lname" => "Carvantes",
                "email" => "pacasepon@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,

            ],
            [

                "fname" => "Cristina Elisa",
                "lname" => "Avila Vallejo",


                "mobile" => "5523524745",
                "email" => "cris_eli84@hotmail.com",

                "state_id" => 1,

                "gender_id" => 2,

                "role_id" => 3,
                "password" => bcrypt(123456)
            ],
            [

                "fname" => "yenely",
                "lname" => "diaz",



                "email" => "lopezyene13@outlook.com",

                "state_id" => 1,

                "gender_id" => 3,

                "role_id" => 3,


            ],
            [

                "fname" => "Felicitas",
                "lname" => "Hernandez Jimenez",



                "email" => "fellyhdz5@gmail.com",

                "state_id" => 1,

                "gender_id" => 3,

                "role_id" => 3,

            ],
            [
                "fname" => "Viviana",
                "lname" => "Sacal Gimbel",
                "email" => "vivianasacal@gmail.com",
                "state_id" => 1,
                "gender_id" => 3,
                "role_id" => 3,
            ]
        ];

        foreach ($usersArr as $user) {

            try {
                User::create([
                    'name' => $user['fname'],
                    'last_name' => $user['lname'],
                    'email' => $user['email'],
                    'password' => bcrypt(12345678),
                    'state_id' => $user['state_id'],
                    'gender_id' => $user['gender_id'],
                    'role_id' => $user['role_id'],
                ]);
            } catch (Exception $e) {
            }
        }
    }
}

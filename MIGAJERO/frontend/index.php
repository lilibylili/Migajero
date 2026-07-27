<?php
// frontend/index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Oficial de Autodiagnóstico Anti-Migajas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>🚨 Test Definitivo: ¿Sigues siendo un Migajero? 🚨</h1>
        <p class="subtitle">Con este test sacado del culo, lo sabremos</p>
        
        <form action="../backend/guardar_resultado.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre de la víctima (tu nombre):</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ej. Migajero">
            </div>

            <?php
            // Arreglo de 20 preguntas con opciones de longitud similar para evitar trampas visuales
            $preguntas = [
                1 => [
                    "enunciado" => "Tu ex reaparece a las 3:00 AM un sábado escribiéndote: 'Extraño cuando me escuchabas llorar'. ¿Qué haces?",
                    "opciones" => [
                        1 => "La dejas en visto, apagas el teléfono y duermes como un rey.",
                        3 => "Le contestas al día siguiente con un seco 'Hola, ¿todo bien?' por cortesía.",
                        4 => "Te levantas de la cama, le pides un taxi a su casa y le compras un café."
                    ]
                ],
                2 => [
                    "enunciado" => "Una chica te invita a salir, pero a última hora te dice: 'Ay, se me complicó, ¿puedes pasar viendo pagando mi factura de internet primero?'.",
                    "opciones" => [
                        1 => "La mandas cordialmente a volar y bloqueas su número al instante.",
                        3 => "Dudas un poco, le dices que no tienes saldo pero le ofreces hablar por videollamada.",
                        4 => "Le haces la transferencia bancaria pensando que así valorará más tu gran corazón."
                    ]
                ],
                3 => [
                    "enunciado" => "Ves en redes sociales que la chica que te gusta sube una foto con un patán que la trata mal. Tu reacción inmediata es:",
                    "opciones" => [
                        1 => "Seguir con tu vida, dejar de seguirla y reírte de su pésimo gusto en silencio.",
                        3 => "Darle like a la foto para que note que sigues ahí presente y maduro.",
                        4 => "Comentarle un emoji de corazón roto y escribirle al privado para preguntarle si está bien."
                    ]
                ],
                4 => [
                    "enunciado" => "Te pide prestado dinero para un 'emergencia médica urgente de su mascota' que ya te ha inventado 4 veces este mes.",
                    "opciones" => [
                        1 => "Le recomiendas una veterinaria pública y le dices que no puedes.",
                        3 => "Le prestas solo la mitad para ver si al menos te devuelve algo esta vez.",
                        4 => "Le pides prestado a tus amigos para cubrirle el monto completo porque 'ella lo vale'."
                    ]
                ],
                5 => [
                    "enunciado" => "Salen a comer y ella se pasa toda la cita hablándote maravillas de su exnovio tóxico. Tú piensas:",
                    "opciones" => [
                        1 => "Pedir la cuenta, pagar lo tuyo, despedirte educadamente y no volver a salir jamás.",
                        3 => "Escucharla pacientemente esperando que en algún momento note lo buen partido que eres.",
                        4 => "Ofrecerte a ser su paño de lágrimas y pagarle la cena completa como premio consuelo."
                    ]
                ],
                6 => [
                    "enunciado" => "Te deja en visto en WhatsApp durante 3 días y de la nada te manda un sticker gracioso como si nada hubiera pasado.",
                    "opciones" => [
                        1 => "La ignoras por completo o le respondes con un frío monosílabo horas después.",
                        3 => "Le sigues la corriente haciéndote el gracioso para no arruinar el momento.",
                        4 => "Le respondes en menos de 5 segundos celebrando que por fin se acordó de ti."
                    ]
                ],
                7 => [
                    "enunciado" => "Organizan una salida grupal con tus amigos de siempre, pero a última hora te dice que solo va si la acompañas a buscar ropa.",
                    "opciones" => [
                        1 => "Le dices que ya quedaste con tus amigos y que nos vemos otro día.",
                        3 => "Intentas negociar ir una hora a las tiendas y luego ver a tus amigos.",
                        4 => "Cancelas con tus amigos, la acompañas toda la tarde cargando bolsas y le pagas un helado."
                    ]
                ],
                8 => [
                    "enunciado" => "Te enteras por fuentes confiables que se burla de ti con sus amigas llamándote 'el eterno mandadero'. ¿Cuál es tu postura?",
                    "opciones" => [
                        1 => "Eliminas todo contacto y te alejas con dignidad absoluta.",
                        3 => "Te da vergüenza pero te convences de que 'la gente habla por envidia'.",
                        4 => "Te disculpas por si acaso hayas hecho algo mal para que se burlen de ti."
                    ]
                ],
                9 => [
                    "enunciado" => "Te invita a su cumpleaños, pero te aclara: 'No te compro entrada porque no tengo, pero si quieres me traes el regalo que tanto me gustó'.",
                    "opciones" => [
                        1 => "Le dices que tienes un compromiso familiar ineludible y no vas.",
                        3 => "Vas a la fiesta, le llevas un detalle económico y te la pasas incómodo en una esquina.",
                        4 => "Le compras el regalo más caro de su lista y te quedas cuidándole la cartera toda la noche."
                    ]
                ],
                10 => [
                    "enunciado" => "Cada vez que necesita un favor de programación, formatear su laptop o hacer tareas universitarias, te escribe. Fuera de eso, ni te saluda.",
                    "opciones" => [
                        1 => "Le cobras tarifa técnica por adelantado o le dices que estás ocupado.",
                        3 => "Le ayudas de mala gana pero terminas haciéndole todo el trabajo gratis.",
                        4 => "Te desvelas toda la madrugada terminándole el proyecto con tal de verla contenta."
                    ]
                ],
                11 => [
                    "enunciado" => "Te dice abiertamente: 'Yo te veo solo como un amigo muy especial, como un hermano'. Tú por dentro:",
                    "opciones" => [
                        1 => "Aceptas la realidad, pones distancia y buscas alguien que sí te valore.",
                        3 => "Piensas que es una prueba de resistencia y que con paciencia vas a conquistar su corazón.",
                        4 => "Te autoproclamas su protector incondicional esperando el milagro divino."
                    ]
                ],
                12 => [
                    "enunciado" => "Subes una foto donde sales bien arreglado y ella en lugar de un cumplido te pone: 'Jajaja qué gracioso sales ahí'.",
                    "opciones" => [
                        1 => "Le das 'Me divierte' al comentario y sigues brillando.",
                        3 => "Te da bajón pero le contestas con un emoji nervioso intentando justificar tu estilo.",
                        4 => "Borras la foto inmediatamente para no darle pena a los demás."
                    ]
                ],
                13 => [
                    "enunciado" => "Te pide que le guardes un secreto oscuro sobre otra relación paralela que tiene para que su actual novio no se entere.",
                    "opciones" => [
                        1 => "Le dices que no te metas en esos líos de infidelidades y cortas comunicación.",
                        3 => "Aceptas incómodo con tal de no perder su confianza y amistad.",
                        4 => "Te vuelves su cómplice oficial y mientes por ella cuantas veces sea necesario."
                    ]
                ],
                14 => [
                    "enunciado" => "Organizan una cita romántica y ella se la pasa respondiendo mensajes de otro chico en la mesa frente a ti.",
                    "opciones" => [
                        1 => "Te levantas de la mesa, dejas dinero para tu parte del consumo y te vas.",
                        3 => "Te quedas callado haciendo gestos incómodos esperando que guarde el celular.",
                        4 => "Le sonríes comprensivo y le dices: 'Tr tranquila, atiende tus cosas, yo espero'."
                    ]
                ],
                15 => [
                    "enunciado" => "Te bloquea de todas partes porque le dijiste que te molestaba que solo te buscara cuando necesitaba favores.",
                    "opciones" => [
                        1 => "Celebras tu libertad con tus amigos y sales a festejar.",
                        3 => "Te pones triste un par de días pero aguantas la tentación de buscarla.",
                        4 => "Le escribes por Instagram alternativo o correo electrónico pidiéndole perdón por haberte defendido."
                    ]
                ],
                16 => [
                    "enunciado" => "Llega Navidad y le compras un detalle bonito. Ella te regala un chicle usado o te dice 'ay, me olvidé de comprarte algo'.",
                    "opciones" => [
                        1 => "Aprendes la lección, guardas tu distancia y jamás vuelves a gastar en ella.",
                        3 => "Sonríes fingiendo que no te importa aunque por dentro sientas que te aplastaron el alma.",
                        4 => "Le dices: 'No te preocupes, con tu sonrisa me basta y sobra'."
                    ]
                ],
                17 => [
                    "enunciado" => "Te enteras que sale con el chico que peor reputación tiene de la facultad, ese que le rompe el corazón a todas.",
                    "opciones" => [
                        1 => "Piensas: 'Allá ella, que disfrute su caída' y sigues con tus metas.",
                        3 => "Le aconsejas una vez y te mantienes al margen observando el desastre.",
                        4 => "Te quedas de guardia en la puerta de su casa por si acaso el sujeto la hace llorar."
                    ]
                ],
                18 => [
                    "enunciado" => "Te pide las llaves de tu departamento para quedarse a estudiar sola... pero descubres que las usa para citas con otra persona.",
                    "opciones" => [
                        1 => "Cambias la cerradura, echas sus cosas a la calle y le exiges explicaciones definitivas.",
                        3 => "Te enojas muchísimo pero le permites que se excuse con alguna mentira absurda.",
                        4 => "Te disculpas tú por haber revisado tus propias cosas y le vuelves a dar copia de la llave."
                    ]
                ],
                19 => [
                    "enunciado" => "Un amigo te dice directamente: 'Hermano, date cuenta, eres su alfombra'. ¿Cómo reaccionas?",
                    "opciones" => [
                        1 => "Le agradeces el baldazo de agua fría y reflexionas sobre tu dignidad.",
                        3 => "Te enojas con tu amigo porque 'él no conoce la verdadera faceta de ella'.",
                        4 => "Te alejas de tu amigo para seguir defendiendo a la persona que te usa."
                    ]
                ],
                20 => [
                    "enunciado" => "Si tuvieras que definir tu historial amoroso en una sola frase de película, ¿cuál encajaría mejor?",
                    "opciones" => [
                        1 => "'Renacer de las cenizas con dignidad y amor propio intacto.'",
                        3 => "'La esperanza es lo último que se pierde aunque duela.'",
                        4 => "'Nací para servir de escalón para que otros sean felices con ella.'"
                    ]
                ]
            ];

            foreach ($preguntas as $num => $p) {
                echo '<div class="pregunta-card">';
                echo '<h3>Pregunta ' . $num . ' de 20</h3>';
                echo '<p class="enunciado">' . $p['enunciado'] . '</p>';
                echo '<div class="opciones">';
                
                // Mezclamos un poco visualmente pero los valores de los inputs controlan el nivel de migajas
                foreach ($p['opciones'] as $valor => $texto) {
                    echo '<label class="opcion-label">';
                    echo '<input type="radio" name="p[' . $num . ']" value="' . $valor . '" required> ';
                    echo '<span>' . $texto . '</span>';
                    echo '</label>';
                }
                
                echo '</div>';
                echo '</div>';
            }
            ?>

            <button type="submit" class="btn-enviar">Enviar Test para Diagnóstico</button>
        </form>
    </div>
</body>
</html>
<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the.
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * AI Skill Navigator plugin file.
 *
 * @package    local_aiskillnavigator
 * @copyright  2026 Luca Magrini
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded
defined('MOODLE_INTERNAL') || die();

$string['ai_empty_response'] = 'El proveedor de IA no devolvió ninguna respuesta. Comprueba la configuración del proveedor e inténtalo de nuevo.';
$string['ai_recommendation'] = 'Prototipo de recomendación de IA';
$string['aiskillnavigator:manageassessments'] = 'Gestionar evaluaciones de IA';
$string['aiskillnavigator:managematerials'] = 'Gestionar materiales de IA del profesorado';
$string['aiskillnavigator:viewstudent'] = 'Usar herramientas de IA para estudiantes';
$string['aiskillnavigator:viewteacher'] = 'Usar herramientas de IA para docentes';
$string['aitutor'] = 'Tutor de IA';
$string['apikey'] = 'Clave de API de IA';
$string['apikey_desc'] = 'Clave de API para el proveedor externo de IA.';
$string['assessmentbusy'] = 'Esta evaluación se está actualizando. Vuelve a intentarlo dentro de unos momentos.';
$string['assessmentchanged'] = 'La evaluación cambió mientras respondías. Recárgala antes de enviarla.';
$string['assessmentquestionslocked'] = 'Esta evaluación ya tiene intentos de estudiantes. Crea una nueva evaluación para cambiar sus preguntas; los resultados existentes se conservarán.';
$string['embeddingmodel'] = 'Modelo de embeddings';
$string['embeddingmodel_desc'] = 'Modelo usado para generar embeddings de RAG. Para Ollama: nomic-embed-text. Para OpenAI: text-embedding-3-small.';
$string['expiredpracticequiz'] = 'Este cuestionario de práctica no está disponible o ha caducado. Genera uno nuevo en este curso.';
$string['flashcards_answer'] = 'Respuesta';
$string['flashcards_backtocourse'] = 'Volver al curso';
$string['flashcards_course'] = 'Curso: {$a}';
$string['flashcards_deckempty'] = 'No se puede usar este mazo.';
$string['flashcards_decklabel'] = 'Mazo';
$string['flashcards_deckopen'] = 'Abrir mazo';
$string['flashcards_deckproblem'] = 'Mazo {$a->deck}: {$a->problem}';
$string['flashcards_error_cardstype'] = 'El campo de tarjetas debe ser una matriz JSON.';
$string['flashcards_error_cardtype'] = 'Cada tarjeta debe ser un objeto JSON ({$a}).';
$string['flashcards_error_decktype'] = 'El mazo debe ser un objeto JSON.';
$string['flashcards_error_deckunreadable'] = 'No se puede leer el archivo del mazo ({$a}).';
$string['flashcards_error_fieldempty'] = 'Un campo obligatorio está vacío ({$a}).';
$string['flashcards_error_fieldmissing'] = 'Falta un campo obligatorio ({$a}).';
$string['flashcards_error_fieldtoolong'] = 'Un campo supera el límite documentado ({$a}).';
$string['flashcards_error_fieldtype'] = 'Un campo tiene un tipo inesperado ({$a}).';
$string['flashcards_error_invalidjson'] = 'El mazo no contiene JSON válido ({$a}).';
$string['flashcards_error_nocards'] = 'El mazo no contiene ninguna tarjeta.';
$string['flashcards_error_unknownfield'] = 'El mazo contiene un campo que no forma parte del formato documentado ({$a}).';
$string['flashcards_hideanswer'] = 'Ocultar respuesta';
$string['flashcards_intro'] = 'Revela la respuesta a tu ritmo, desplázate entre las tarjetas y mezcla el mazo.';
$string['flashcards_keyboardhint'] = 'Usa Tab para llegar a los controles. Dentro del área de las tarjetas, las flechas izquierda y derecha permiten desplazarse entre ellas.';
$string['flashcards_next'] = 'Tarjeta siguiente';
$string['flashcards_nodecks'] = 'No hay ningún mazo de tarjetas disponible.';
$string['flashcards_nodeckshelp'] = 'Un administrador del sitio puede añadir un mazo al directorio flashcards/decks del complemento. El formato del mazo está documentado en community/flashcards/README.md.';
$string['flashcards_previous'] = 'Tarjeta anterior';
$string['flashcards_progress'] = 'Tarjeta {$a->position} de {$a->total}';
$string['flashcards_question'] = 'Pregunta';
$string['flashcards_showanswer'] = 'Mostrar respuesta';
$string['flashcards_shuffle'] = 'Mezclar el mazo';
$string['invalidgeneratedquiz'] = 'El proveedor devolvió un cuestionario no válido. Genera uno nuevo.';
$string['invalidrequestmethod'] = 'Usa el formulario para enviar esta acción.';
$string['main_gap'] = 'Brecha principal de competencias';
$string['materialsyncbusy'] = 'Este curso ya se está sincronizando. Vuelve a intentarlo cuando finalice la tarea en curso.';
$string['materialsynchronisationhelp'] = 'La sincronización se ejecuta en segundo plano y requiere el cron de Moodle. Los materiales existentes seguirán disponibles mientras se ejecuta.';
$string['materialsyncqueued'] = 'Sincronización en cola. El cron de Moodle extraerá e indexará los materiales del curso. Actualiza esta página cuando termine la tarea.';
$string['mindmap_fallbacknotice'] = 'La IA no generó un mapa mental utilizable. Se muestra una plantilla de estudio genérica. Comprueba el tema y los materiales seleccionados e inténtalo de nuevo. Si el problema continúa, pide al administrador del sitio que revise el proveedor de IA.';
$string['mindmap_fallbacksubtitle'] = 'Plantilla de estudio genérica';
$string['mindmap_topic'] = 'Tema del mapa mental';
$string['mindmapgenerator'] = 'Generador de mapas mentales con IA';
$string['page_adaptive_review_heading'] = 'Repaso adaptativo';
$string['page_adaptive_review_title'] = 'Repaso adaptativo';
$string['page_assessment_heading'] = 'Evaluaciones de IA';
$string['page_assessment_title'] = 'Evaluaciones de IA';
$string['page_course_builder_heading'] = 'Creador de cursos con IA';
$string['page_course_builder_title'] = 'Creador de cursos con IA';
$string['page_flashcards_heading'] = 'Tarjetas didácticas';
$string['page_flashcards_title'] = 'Tarjetas didácticas';
$string['page_gap_analysis_heading'] = 'Análisis de carencias de aprendizaje con IA';
$string['page_gap_analysis_title'] = 'Análisis de carencias de aprendizaje con IA';
$string['page_index_heading_1'] = 'AI Skill Navigator';
$string['page_index_heading_2'] = 'AI Skill Navigator';
$string['page_index_title_1'] = 'AI Skill Navigator';
$string['page_index_title_2'] = 'AI Skill Navigator';
$string['page_mindmapgenerator_heading'] = 'Generador de mapas mentales con IA';
$string['page_mindmapgenerator_title'] = 'Generador de mapas mentales con IA';
$string['page_simulator_finder_heading'] = 'Buscador de simuladores con IA';
$string['page_simulator_finder_title'] = 'Buscador de simuladores con IA';
$string['page_teacher_assessments_heading'] = 'Pruebas iniciales y finales';
$string['page_teacher_assessments_title'] = 'Pruebas iniciales y finales';
$string['page_teacher_heading'] = 'Panel del profesorado';
$string['page_teacher_materials_heading'] = 'Materiales del curso / RAG';
$string['page_teacher_materials_title'] = 'Materiales del curso / RAG';
$string['page_teacher_simulations_heading'] = 'Simulaciones guardadas';
$string['page_teacher_simulations_title'] = 'Simulaciones guardadas';
$string['page_teacher_title'] = 'Panel del profesorado';
$string['page_tutor_analytics_heading'] = 'Análisis del tutor';
$string['page_tutor_analytics_title'] = 'Análisis del tutor';
$string['page_tutor_heading'] = 'Tutor de IA';
$string['page_tutor_title'] = 'Tutor de IA';
$string['pluginname'] = 'AI Skill Navigator';
$string['privacy:metadata:configured_ai_provider'] = 'Proveedor externo de IA opcional configurado por el administrador del sitio.';
$string['privacy:metadata:content'] = 'Contenido proporcionado o extraído por el usuario.';
$string['privacy:metadata:courseid'] = 'Identificador del curso.';
$string['privacy:metadata:local_aiskillnavigator_ass_att'] = 'Intentos de estudiantes en evaluaciones creadas por docentes.';
$string['privacy:metadata:local_aiskillnavigator_assessment'] = 'Evaluaciones iniciales y finales creadas por docentes.';
$string['privacy:metadata:local_aiskillnavigator_attempt'] = 'Intentos de cuestionarios de IA de los estudiantes.';
$string['privacy:metadata:local_aiskillnavigator_chunk'] = 'Fragmentos de búsqueda generados a partir de los materiales del curso.';
$string['privacy:metadata:local_aiskillnavigator_material'] = 'Materiales del curso almacenados para el aprendizaje asistido por IA.';
$string['privacy:metadata:local_aiskillnavigator_sim'] = 'Sugerencias y actividades de simulación guardadas.';
$string['privacy:metadata:local_aiskillnavigator_tutor_sig'] = 'Preguntas e indicadores de interacción con el tutor.';
$string['privacy:metadata:timecreated'] = 'Fecha y hora de creación del registro.';
$string['privacy:metadata:timemodified'] = 'Fecha y hora de la última modificación del registro.';
$string['privacy:metadata:userid'] = 'Identificador del usuario.';
$string['provider'] = 'Proveedor de IA';
$string['provider_desc'] = 'Selecciona el proveedor de IA que usará el complemento.';
$string['quiz_topic'] = 'Tema del cuestionario';
$string['quizgenerator'] = 'Generador de cuestionarios con IA';
$string['recommendations'] = 'Recomendaciones';
$string['settings'] = 'Ajustes de AI Skill Navigator';
$string['settings_allowdestructivecoursebuilder'] = 'Permitir acciones destructivas del Creador de cursos con IA';
$string['settings_allowdestructivecoursebuilder_desc'] = 'Si se desactiva, el Creador de cursos con IA podrá crear secciones y adjuntar archivos, pero no podrá cambiar el nombre, ocultar, mover, duplicar ni eliminar secciones existentes.';
$string['settings_apikey'] = 'Clave de API';
$string['settings_apikey_desc'] = 'Guarda la clave solo en los ajustes de Moodle. Déjalo vacío para proveedores locales o de prototipo.';
$string['settings_autoblockcourses'] = 'Añadir automáticamente el bloque AI Skill Navigator a los cursos';
$string['settings_autoblockcourses_desc'] = 'Si se activa, el complemento añade el bloque AI Skill Navigator a los cursos nuevos o actualizados. Está desactivado de forma predeterminada en instalaciones de Marketplace o producción.';
$string['settings_autosynccourseresources'] = 'Sincronizar automáticamente los recursos del curso ante eventos de Moodle';
$string['settings_autosynccourseresources_desc'] = 'Si se activa, los cambios en los recursos del curso se indexan automáticamente para los materiales de IA. Está desactivado de forma predeterminada para evitar el procesamiento inesperado del contenido del profesorado.';
$string['settings_customheadersjson'] = 'JSON de encabezados personalizados';
$string['settings_customheadersjson_desc'] = 'Ejemplo: {"Authorization":"Bearer {{apikey}}","Content-Type":"application/json"}';
$string['settings_customheading'] = 'Proveedor HTTP personalizado';
$string['settings_customheading_desc'] = 'Úsalo solo si tu proveedor no es compatible directamente.';
$string['settings_customrequesttemplate'] = 'Plantilla JSON de solicitud personalizada';
$string['settings_customrequesttemplate_desc'] = 'Marcadores disponibles: {{model}}, {{system}}, {{prompt}}, {{max_tokens}}, {{apikey}}.';
$string['settings_customresponsepath'] = 'Ruta de respuesta personalizada';
$string['settings_customresponsepath_desc'] = 'Ejemplos: choices.0.message.content, candidates.0.content.parts.0.text o _raw.';
$string['settings_embeddingapikey'] = 'Clave de API de embeddings';
$string['settings_embeddingapikey_desc'] = 'Opcional. Si está vacía, se reutiliza la clave de API principal.';
$string['settings_embeddingendpoint'] = 'Endpoint de embeddings';
$string['settings_embeddingendpoint_desc'] = 'Opcional. Para Ollama, usa http://host.docker.internal:11434. Para API compatibles con OpenAI, usa el endpoint base.';
$string['settings_embeddingheadersjson'] = 'JSON de encabezados personalizados para embeddings';
$string['settings_embeddingheading'] = 'Embeddings de RAG';
$string['settings_embeddingheading_desc'] = 'Configura los embeddings usados para los materiales del curso / RAG. Deja los campos vacíos para usar valores predeterminados seguros.';
$string['settings_embeddingmodel'] = 'Modelo de embeddings';
$string['settings_embeddingmodel_desc'] = 'Ejemplos: nomic-embed-text, text-embedding-3-small.';
$string['settings_embeddingprovider'] = 'Proveedor de embeddings';
$string['settings_embeddingprovider_custom'] = 'Embeddings HTTP personalizados';
$string['settings_embeddingprovider_ollama'] = 'Embeddings locales de Ollama';
$string['settings_embeddingprovider_openai'] = 'Embeddings compatibles con OpenAI';
$string['settings_embeddingprovider_same'] = 'Misma familia que el proveedor de chat';
$string['settings_embeddingrequesttemplate'] = 'Plantilla de solicitud personalizada para embeddings';
$string['settings_embeddingrequesttemplate_desc'] = 'Marcadores disponibles: {{model}}, {{input}}, {{apikey}}.';
$string['settings_embeddingresponsepath'] = 'Ruta de respuesta personalizada para embeddings';
$string['settings_embeddingresponsepath_desc'] = 'Valor predeterminado: data.0.embedding';
$string['settings_enablelocalocr'] = 'Activar OCR local';
$string['settings_enablelocalocr_desc'] = 'Si se activa, los PDF escaneados, los archivos de imagen directos y las imágenes incrustadas en PPTX/DOCX se procesan con OCR local cuando es posible.';
$string['settings_enablemathjaxcdn'] = 'Activar CDN externo de MathJax';
$string['settings_enablemathjaxcdn_desc'] = 'Si se activa, las páginas del tutor pueden cargar MathJax desde jsDelivr para mostrar ecuaciones. Está desactivado de forma predeterminada por privacidad y para instalaciones de producción sin conexión.';
$string['settings_endpoint'] = 'Endpoint';
$string['settings_endpoint_desc'] = 'Déjalo vacío para usar el endpoint predeterminado de Gemini/OpenRouter/OpenAI/Groq/DeepSeek/Ollama. Es obligatorio para HTTP personalizado o proveedores genéricos compatibles con OpenAI.';
$string['settings_externalaiapproved'] = 'Autorizar IA externa para materiales del profesorado';
$string['settings_externalaiapproved_desc'] = 'Si se desactiva, los materiales del curso nunca se envían a proveedores externos de IA. Los proveedores locales o de prototipo no se ven afectados. Si se activa, también se requiere la aprobación del docente para cada material.';
$string['settings_mainheading'] = 'Configuración del proveedor de IA';
$string['settings_mainheading_desc'] = 'Configura el proveedor de IA que usará el complemento. El modo de prototipo funciona sin claves de API externas y se recomienda para las primeras pruebas de instalación.';
$string['settings_maxuploadbytes'] = 'Tamaño máximo de carga de materiales del profesorado en bytes';
$string['settings_maxuploadbytes_desc'] = 'El límite de producción predeterminado es 25 MB. Auméntalo solo si los límites de carga de PHP/Moodle y la memoria del servidor lo permiten.';
$string['settings_model'] = 'Modelo';
$string['settings_model_desc'] = 'Ejemplos: gemini-1.5-flash, deepseek/deepseek-chat, gpt-4o-mini, qwen2.5:3b.';
$string['settings_ocrheading'] = 'Extracción OCR local';
$string['settings_ocrheading_desc'] = 'El OCR local permite leer PDF escaneados e imágenes incrustadas en PPTX/DOCX. Usa herramientas locales de Tesseract/Poppler en el servidor o contenedor, no una API externa.';
$string['settings_ocrlanguages'] = 'Idiomas del OCR';
$string['settings_ocrlanguages_desc'] = 'Códigos de idioma de Tesseract. Recomendado para cursos en italiano: ita+eng.';
$string['settings_ocrmaximagebytes'] = 'Tamaño máximo de imagen para OCR en bytes';
$string['settings_ocrmaximagebytes_desc'] = 'Se omiten las imágenes que superen este tamaño para evitar tiempos de espera. Valor predeterminado: 18 MB.';
$string['settings_ocrmaximages'] = 'Número máximo de imágenes por documento para OCR';
$string['settings_ocrmaximages_desc'] = 'Límite superior de imágenes extraídas de PPTX/DOCX. Los valores más altos tardan más.';
$string['settings_productionheading'] = 'Seguridad en producción';
$string['settings_productionheading_desc'] = 'Controles de seguridad para el uso real en cursos. Mantén desactivadas las acciones destructivas salvo que estés probando con una copia del curso.';
$string['settings_provider'] = 'Proveedor';
$string['settings_provider_aiapi_network'] = 'AI API (aiapi.network)';
$string['settings_provider_anthropic'] = 'API de Anthropic Claude';
$string['settings_provider_custom_http'] = 'JSON HTTP personalizado';
$string['settings_provider_deepseek'] = 'API de DeepSeek';
$string['settings_provider_desc'] = 'Elige dónde se enviarán las solicitudes de IA.';
$string['settings_provider_gemini'] = 'Google Gemini API';
$string['settings_provider_groq'] = 'API de Groq';
$string['settings_provider_mistral'] = 'API de Mistral';
$string['settings_provider_ollama'] = 'Ollama local';
$string['settings_provider_openai'] = 'API de OpenAI';
$string['settings_provider_openai_compatible'] = 'API genérica compatible con OpenAI';
$string['settings_provider_openrouter'] = 'Pasarela multi-LLM de OpenRouter';
$string['settings_provider_prototype'] = 'Proveedor de prototipo/demo: sin llamadas externas';
$string['settings_requesttimeout'] = 'Tiempo de espera de la solicitud de IA (segundos)';
$string['settings_requesttimeout_desc'] = 'Tiempo máximo de espera para una respuesta de generación de cualquier proveedor de IA. Valor predeterminado: 60 segundos. Los valores se limitan al intervalo de 10 a 600 segundos; los valores no válidos o no positivos usan el valor predeterminado. También puede ser necesario ajustar los tiempos de espera del servidor web y del proxy.';
$string['settings_searchapikey'] = 'Clave de API de búsqueda';
$string['settings_searchapikey_desc'] = 'No incluyas esta clave en el código ni en GitHub. Guárdala solo en los ajustes de Moodle.';
$string['settings_searchendpoint'] = 'Endpoint de búsqueda';
$string['settings_searchendpoint_desc'] = 'Opcional. Déjalo vacío para usar el endpoint predeterminado del proveedor seleccionado.';
$string['settings_searchheading'] = 'Búsqueda web en tiempo real';
$string['settings_searchheading_desc'] = 'API de búsqueda opcional que el Buscador de simuladores usa para verificar simuladores y herramientas en línea. Déjala desactivada si no tienes una clave de API de búsqueda.';
$string['settings_searchprovider'] = 'Proveedor de búsqueda';
$string['settings_searchprovider_brave'] = 'Brave Search API';
$string['settings_searchprovider_desc'] = 'Usa Tavily para búsquedas orientadas a IA, Brave para búsquedas independientes, SerpAPI para resultados al estilo de Google, o bien Keenable o TinySearch.';
$string['settings_searchprovider_none'] = 'Desactivada';
$string['settings_searchprovider_serpapi'] = 'Búsqueda de Google con SerpAPI';
$string['settings_searchprovider_keenable'] = 'Keenable';
$string['settings_searchprovider_tavily'] = 'Tavily Search API';
$string['settings_searchprovider_tinysearch'] = 'TinySearch (TinyFish)';
$string['simulator_material_unreadable'] = 'El material seleccionado no contiene texto legible.';
$string['simulator_select_material'] = 'Selecciona al menos un material del curso antes de generar un ejercicio de simulación.';
$string['skills'] = 'Competencias';
$string['studentdashboard'] = 'Panel del estudiante';
$string['synchronisematerials'] = 'Sincronizar materiales del curso';
$string['teacherdashboard'] = 'Panel del profesorado';
$string['tutor_analytics_help'] = 'Para generar el informe, inicia sesión con una cuenta de estudiante, abre Herramientas para estudiantes > Tutor de IA y haz una pregunta. Después, vuelve aquí o actualiza la página. Los intentos normales de los cuestionarios de Moodle aparecen en el panel del profesorado. Las etiquetas de competencias y dificultad se basan en palabras clave; no son calificaciones.';
$string['tutor_analytics_intro'] = 'Este informe resume las preguntas respondidas por el Tutor de IA en este curso. Se actualiza automáticamente después de cada respuesta correcta del tutor.';
$string['tutor_question'] = 'Hacer una pregunta';

$string['quizgeneratingstatus'] = 'Se está generando tu cuestionario. Mantén esta página abierta y no vuelvas a enviarlo.';
$string['quizgeneratinglabel'] = 'Generando cuestionario...';

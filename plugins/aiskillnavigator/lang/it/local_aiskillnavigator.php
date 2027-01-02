<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the.
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License.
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

$string['ai_empty_response'] = 'Il provider di IA non ha restituito alcuna risposta. Controlla le impostazioni del provider e riprova.';
$string['ai_recommendation'] = 'Prototipo di raccomandazione IA';
$string['aiskillnavigator:manageassessments'] = 'Gestire le valutazioni IA';
$string['aiskillnavigator:managematerials'] = 'Gestire i materiali didattici IA';
$string['aiskillnavigator:viewstudent'] = 'Usare gli strumenti IA per gli studenti';
$string['aiskillnavigator:viewteacher'] = 'Usare gli strumenti IA per i docenti';
$string['aitutor'] = 'Tutor IA';
$string['apikey'] = 'Chiave API IA';
$string['apikey_desc'] = 'Chiave API del provider IA esterno.';
$string['assessmentbusy'] = 'Questa valutazione è in aggiornamento. Riprova tra poco.';
$string['assessmentchanged'] = 'La valutazione è cambiata mentre rispondevi. Ricaricala prima di inviarla.';
$string['assessmentquestionslocked'] = 'Questa valutazione contiene già tentativi degli studenti. Crea una nuova valutazione per modificarne le domande; i risultati esistenti sono stati conservati.';
$string['embeddingmodel'] = 'Modello di embedding';
$string['embeddingmodel_desc'] = 'Modello usato per generare gli embedding RAG. Per Ollama: nomic-embed-text. Per OpenAI: text-embedding-3-small.';
$string['expiredpracticequiz'] = 'Questo quiz di esercitazione non è disponibile o è scaduto. Genera un nuovo quiz nel corso.';
$string['flashcards_answer'] = 'Risposta';
$string['flashcards_backtocourse'] = 'Torna al corso';
$string['flashcards_course'] = 'Corso: {$a}';
$string['flashcards_deckempty'] = 'Non è possibile usare questo mazzo.';
$string['flashcards_decklabel'] = 'Mazzo';
$string['flashcards_deckopen'] = 'Apri il mazzo';
$string['flashcards_deckproblem'] = 'Mazzo {$a->deck}: {$a->problem}';
$string['flashcards_error_cardstype'] = 'Il campo delle carte deve essere un array JSON.';
$string['flashcards_error_cardtype'] = 'Ogni carta deve essere un oggetto JSON ({$a}).';
$string['flashcards_error_decktype'] = 'Il mazzo deve essere un oggetto JSON.';
$string['flashcards_error_deckunreadable'] = 'Impossibile leggere il file del mazzo ({$a}).';
$string['flashcards_error_fieldempty'] = 'Un campo obbligatorio è vuoto ({$a}).';
$string['flashcards_error_fieldmissing'] = 'Manca un campo obbligatorio ({$a}).';
$string['flashcards_error_fieldtoolong'] = 'Un campo supera il limite documentato ({$a}).';
$string['flashcards_error_fieldtype'] = 'Un campo ha un tipo imprevisto ({$a}).';
$string['flashcards_error_invalidjson'] = 'Il mazzo non contiene JSON valido ({$a}).';
$string['flashcards_error_nocards'] = 'Il mazzo non contiene carte.';
$string['flashcards_error_unknownfield'] = 'Il mazzo contiene un campo non previsto dal formato documentato ({$a}).';
$string['flashcards_hideanswer'] = 'Nascondi la risposta';
$string['flashcards_intro'] = 'Scopri la risposta al tuo ritmo, spostati tra le carte e mescola il mazzo.';
$string['flashcards_keyboardhint'] = 'Usa Tab per raggiungere i controlli. Nell’area della carta, i tasti freccia sinistra e destra passano da una carta all’altra.';
$string['flashcards_next'] = 'Carta successiva';
$string['flashcards_nodecks'] = 'Non è disponibile alcun mazzo di flashcard.';
$string['flashcards_nodeckshelp'] = 'Un amministratore del sito può aggiungere un mazzo alla cartella flashcards/decks del plugin. Il formato del mazzo è documentato in community/flashcards/README.md.';
$string['flashcards_previous'] = 'Carta precedente';
$string['flashcards_progress'] = 'Carta {$a->position} di {$a->total}';
$string['flashcards_question'] = 'Domanda';
$string['flashcards_showanswer'] = 'Mostra la risposta';
$string['flashcards_shuffle'] = 'Mescola il mazzo';
$string['invalidgeneratedquiz'] = 'Il provider ha restituito un quiz non valido. Generane uno nuovo.';
$string['invalidrequestmethod'] = 'Usa il modulo per inviare questa azione.';
$string['main_gap'] = 'Principale lacuna di competenze';
$string['materialsyncbusy'] = 'Questo corso è già in fase di sincronizzazione. Riprova al termine dell’operazione in corso.';
$string['materialsynchronisationhelp'] = 'La sincronizzazione viene eseguita in background e richiede Moodle cron. I materiali esistenti restano disponibili durante l’operazione.';
$string['materialsyncqueued'] = 'Sincronizzazione accodata. Moodle cron estrarrà e indicizzerà i materiali del corso. Aggiorna questa pagina al termine dell’operazione.';
$string['mindmap_fallbacknotice'] = 'L’IA non ha restituito una mappa mentale utilizzabile. Viene mostrato un modello di studio generico. Controlla l’argomento e i materiali selezionati, poi riprova. Se il problema persiste, chiedi all’amministratore del sito di controllare il provider IA.';
$string['mindmap_fallbacksubtitle'] = 'Modello di studio generico';
$string['mindmap_topic'] = 'Argomento della mappa mentale';
$string['mindmapgenerator'] = 'Generatore di mappe mentali IA';
$string['page_adaptive_review_heading'] = 'Ripasso adattivo';
$string['page_adaptive_review_title'] = 'Ripasso adattivo';
$string['page_assessment_heading'] = 'Valutazioni IA';
$string['page_assessment_title'] = 'Valutazioni IA';
$string['page_course_builder_heading'] = 'Creatore di corsi IA';
$string['page_course_builder_title'] = 'Creatore di corsi IA';
$string['page_flashcards_heading'] = 'Flashcard';
$string['page_flashcards_title'] = 'Flashcard';
$string['page_gap_analysis_heading'] = 'Analisi delle lacune di apprendimento IA';
$string['page_gap_analysis_title'] = 'Analisi delle lacune di apprendimento IA';
$string['page_index_heading_1'] = 'AI Skill Navigator';
$string['page_index_heading_2'] = 'AI Skill Navigator';
$string['page_index_title_1'] = 'AI Skill Navigator';
$string['page_index_title_2'] = 'AI Skill Navigator';
$string['page_mindmapgenerator_heading'] = 'Generatore di mappe mentali IA';
$string['page_mindmapgenerator_title'] = 'Generatore di mappe mentali IA';
$string['page_simulator_finder_heading'] = 'Ricerca di simulatori IA';
$string['page_simulator_finder_title'] = 'Ricerca di simulatori IA';
$string['page_teacher_assessments_heading'] = 'Verifiche iniziali/finali';
$string['page_teacher_assessments_title'] = 'Verifiche iniziali/finali';
$string['page_teacher_heading'] = 'Dashboard docente';
$string['page_teacher_materials_heading'] = 'Materiali del corso / RAG';
$string['page_teacher_materials_title'] = 'Materiali del corso / RAG';
$string['page_teacher_simulations_heading'] = 'Simulazioni salvate';
$string['page_teacher_simulations_title'] = 'Simulazioni salvate';
$string['page_teacher_title'] = 'Dashboard docente';
$string['page_tutor_analytics_heading'] = 'Analisi del tutor';
$string['page_tutor_analytics_title'] = 'Analisi del tutor';
$string['page_tutor_heading'] = 'Tutor IA';
$string['page_tutor_title'] = 'Tutor IA';
$string['pluginname'] = 'AI Skill Navigator';
$string['privacy:metadata:configured_ai_provider'] = 'Provider IA esterno facoltativo configurato dall’amministratore del sito.';
$string['privacy:metadata:content'] = 'Contenuto fornito o estratto dall’utente.';
$string['privacy:metadata:courseid'] = 'Identificativo del corso.';
$string['privacy:metadata:local_aiskillnavigator_ass_att'] = 'Tentativi degli studenti nelle valutazioni create dai docenti.';
$string['privacy:metadata:local_aiskillnavigator_assessment'] = 'Valutazioni iniziali e finali create dai docenti.';
$string['privacy:metadata:local_aiskillnavigator_attempt'] = 'Tentativi degli studenti nei quiz IA.';
$string['privacy:metadata:local_aiskillnavigator_chunk'] = 'Frammenti di ricerca generati dai materiali del corso.';
$string['privacy:metadata:local_aiskillnavigator_material'] = 'Materiali del corso salvati per l’apprendimento assistito dall’IA.';
$string['privacy:metadata:local_aiskillnavigator_sim'] = 'Suggerimenti e attività dei simulatori salvati.';
$string['privacy:metadata:local_aiskillnavigator_tutor_sig'] = 'Domande e indicatori di interazione del tutor.';
$string['privacy:metadata:timecreated'] = 'Ora di creazione del record.';
$string['privacy:metadata:timemodified'] = 'Ora di modifica del record.';
$string['privacy:metadata:userid'] = 'Identificativo dell’utente.';
$string['provider'] = 'Provider IA';
$string['provider_desc'] = 'Seleziona il provider IA usato dal plugin.';
$string['quiz_topic'] = 'Argomento del quiz';
$string['quizgenerator'] = 'Generatore di quiz IA';
$string['recommendations'] = 'Raccomandazioni';
$string['settings'] = 'Impostazioni di AI Skill Navigator';
$string['settings_allowdestructivecoursebuilder'] = 'Consenti azioni distruttive al Creatore di corsi IA';
$string['settings_allowdestructivecoursebuilder_desc'] = 'Se disattivato, il Creatore di corsi IA può creare sezioni e allegare file, ma non può rinominare, nascondere, spostare, duplicare o eliminare sezioni esistenti.';
$string['settings_apikey'] = 'Chiave API';
$string['settings_apikey_desc'] = 'Salva la chiave solo nelle impostazioni di Moodle. Lasciala vuota per i provider locali o di prototipo.';
$string['settings_autoblockcourses'] = 'Aggiungi automaticamente il blocco AI Skill Navigator ai corsi';
$string['settings_autoblockcourses_desc'] = 'Se attivato, il plugin aggiunge il blocco AI Skill Navigator ai corsi nuovi o aggiornati. È disattivato per impostazione predefinita nelle installazioni Marketplace/produzione.';
$string['settings_autosynccourseresources'] = 'Sincronizza automaticamente le risorse del corso in risposta agli eventi di Moodle';
$string['settings_autosynccourseresources_desc'] = 'Se attivato, le modifiche alle risorse del corso vengono indicizzate automaticamente per i materiali IA. È disattivato per impostazione predefinita per evitare elaborazioni impreviste dei contenuti dei docenti.';
$string['settings_customheadersjson'] = 'JSON delle intestazioni personalizzate';
$string['settings_customheadersjson_desc'] = 'Esempio: {"Authorization":"Bearer {{apikey}}","Content-Type":"application/json"}';
$string['settings_customheading'] = 'Provider HTTP personalizzato';
$string['settings_customheading_desc'] = 'Usa questa opzione solo se il provider non è supportato direttamente.';
$string['settings_customrequesttemplate'] = 'Modello JSON di richiesta personalizzato';
$string['settings_customrequesttemplate_desc'] = 'Segnaposto disponibili: {{model}}, {{system}}, {{prompt}}, {{max_tokens}}, {{apikey}}.';
$string['settings_customresponsepath'] = 'Percorso di risposta personalizzato';
$string['settings_customresponsepath_desc'] = 'Esempi: choices.0.message.content, candidates.0.content.parts.0.text o _raw.';
$string['settings_embeddingapikey'] = 'Chiave API degli embedding';
$string['settings_embeddingapikey_desc'] = 'Facoltativa. Se vuota, viene riutilizzata la chiave API principale.';
$string['settings_embeddingendpoint'] = 'Endpoint degli embedding';
$string['settings_embeddingendpoint_desc'] = 'Facoltativo. Per Ollama usa http://host.docker.internal:11434. Per le API compatibili con OpenAI usa l’endpoint di base.';
$string['settings_embeddingheadersjson'] = 'JSON delle intestazioni personalizzate per gli embedding';
$string['settings_embeddingheading'] = 'Embedding RAG';
$string['settings_embeddingheading_desc'] = 'Configura gli embedding usati dalla funzione Materiali del corso / RAG. Lascia i campi vuoti per usare valori predefiniti sicuri.';
$string['settings_embeddingmodel'] = 'Modello di embedding';
$string['settings_embeddingmodel_desc'] = 'Esempi: nomic-embed-text, text-embedding-3-small.';
$string['settings_embeddingprovider'] = 'Provider di embedding';
$string['settings_embeddingprovider_custom'] = 'Embedding HTTP personalizzati';
$string['settings_embeddingprovider_ollama'] = 'Embedding locali Ollama';
$string['settings_embeddingprovider_openai'] = 'Embedding compatibili con OpenAI';
$string['settings_embeddingprovider_same'] = 'Stessa famiglia del provider di chat';
$string['settings_embeddingrequesttemplate'] = 'Modello di richiesta degli embedding personalizzato';
$string['settings_embeddingrequesttemplate_desc'] = 'Segnaposto disponibili: {{model}}, {{input}}, {{apikey}}.';
$string['settings_embeddingresponsepath'] = 'Percorso di risposta degli embedding personalizzato';
$string['settings_embeddingresponsepath_desc'] = 'Predefinito: data.0.embedding';
$string['settings_enablelocalocr'] = 'Abilita OCR locale';
$string['settings_enablelocalocr_desc'] = 'Se attivato, i PDF scansionati, i file immagine e le immagini incorporate in PPTX/DOCX vengono elaborati con OCR locale quando possibile.';
$string['settings_enablemathjaxcdn'] = 'Abilita CDN MathJax esterna';
$string['settings_enablemathjaxcdn_desc'] = 'Se attivato, le pagine del tutor possono caricare MathJax da jsDelivr per visualizzare le equazioni. È disattivato per impostazione predefinita per la privacy e per le installazioni di produzione offline.';
$string['settings_endpoint'] = 'Endpoint';
$string['settings_endpoint_desc'] = 'Lascialo vuoto per usare l’endpoint predefinito di Gemini/OpenRouter/OpenAI/Groq/DeepSeek/Ollama. È obbligatorio per HTTP personalizzato o provider generici compatibili con OpenAI.';
$string['settings_externalaiapproved'] = 'Approva l’IA esterna per i materiali dei docenti';
$string['settings_externalaiapproved_desc'] = 'Se disattivato, i materiali del corso non vengono mai inviati a provider IA esterni. I provider locali o di prototipo non sono interessati. Quando è attivato, serve comunque l’approvazione del docente per ogni materiale.';
$string['settings_mainheading'] = 'Configurazione del provider IA';
$string['settings_mainheading_desc'] = 'Configura il provider IA usato dal plugin. La modalità prototipo funziona senza chiavi API esterne ed è consigliata per le prime prove d’installazione.';
$string['settings_maxuploadbytes'] = 'Dimensione massima di caricamento dei materiali dei docenti in byte';
$string['settings_maxuploadbytes_desc'] = 'Il limite di produzione predefinito è 25 MB. Aumentalo solo se i limiti di caricamento di PHP/Moodle e la memoria del server lo consentono.';
$string['settings_model'] = 'Modello';
$string['settings_model_desc'] = 'Esempi: gemini-1.5-flash, deepseek/deepseek-chat, gpt-4o-mini, qwen2.5:3b.';
$string['settings_ocrheading'] = 'Estrazione OCR locale';
$string['settings_ocrheading_desc'] = 'L’OCR locale consente al plugin di leggere PDF scansionati e immagini incorporate in PPTX/DOCX. Usa strumenti locali Tesseract/Poppler nel server o container, non un’API esterna.';
$string['settings_ocrlanguages'] = 'Lingue OCR';
$string['settings_ocrlanguages_desc'] = 'Codici lingua di Tesseract. Consigliato per i corsi in italiano: ita+eng.';
$string['settings_ocrmaximagebytes'] = 'Dimensione massima delle immagini per OCR in byte';
$string['settings_ocrmaximagebytes_desc'] = 'Le immagini più grandi vengono ignorate per evitare timeout. Valore predefinito: 18 MB.';
$string['settings_ocrmaximages'] = 'Numero massimo di immagini per documento da elaborare con OCR';
$string['settings_ocrmaximages_desc'] = 'Limite massimo di immagini estratte da PPTX/DOCX. Valori più alti richiedono più tempo.';
$string['settings_productionheading'] = 'Sicurezza in produzione';
$string['settings_productionheading_desc'] = 'Controlli di sicurezza per l’uso reale nei corsi. Mantieni disattivate le azioni distruttive, salvo durante i test su un corso copiato.';
$string['settings_provider'] = 'Provider';
$string['settings_provider_aiapi_network'] = 'AI API (aiapi.network)';
$string['settings_provider_anthropic'] = 'API Anthropic Claude';
$string['settings_provider_custom_http'] = 'JSON HTTP personalizzato';
$string['settings_provider_deepseek'] = 'API DeepSeek';
$string['settings_provider_desc'] = 'Scegli dove inviare le richieste IA.';
$string['settings_provider_gemini'] = 'API Google Gemini';
$string['settings_provider_groq'] = 'API Groq';
$string['settings_provider_mistral'] = 'API Mistral';
$string['settings_provider_ollama'] = 'Ollama locale';
$string['settings_provider_openai'] = 'API OpenAI';
$string['settings_provider_openai_compatible'] = 'API generica compatibile con OpenAI';
$string['settings_provider_openrouter'] = 'Gateway multi-LLM OpenRouter';
$string['settings_provider_prototype'] = 'Provider prototipo/demo - nessuna chiamata esterna';
$string['settings_requesttimeout'] = 'Timeout della richiesta IA (secondi)';
$string['settings_requesttimeout_desc'] = 'Tempo massimo di attesa per una risposta di generazione da qualsiasi provider IA. Valore predefinito: 60 secondi. I valori sono limitati all’intervallo 10–600 secondi; i valori non validi o non positivi usano il valore predefinito. Potrebbe essere necessario modificare anche i timeout del server web e del proxy.';
$string['settings_searchapikey'] = 'Chiave API di ricerca';
$string['settings_searchapikey_desc'] = 'Non inserire questa chiave nel codice o su GitHub. Salvala solo nelle impostazioni di Moodle.';
$string['settings_searchendpoint'] = 'Endpoint di ricerca';
$string['settings_searchendpoint_desc'] = 'Facoltativo. Lascialo vuoto per usare l’endpoint predefinito del provider selezionato.';
$string['settings_searchheading'] = 'Ricerca web in tempo reale';
$string['settings_searchheading_desc'] = 'API di ricerca facoltativa usata da Ricerca simulatori per verificare simulatori e strumenti online. Lasciala disattivata se non disponi di una chiave API di ricerca.';
$string['settings_searchprovider'] = 'Provider di ricerca';
$string['settings_searchprovider_brave'] = 'API Brave Search';
$string['settings_searchprovider_desc'] = 'Usa Tavily per la ricerca orientata all’IA, Brave per la ricerca indipendente, SerpAPI per risultati simili a Google, oppure Keenable o TinySearch.';
$string['settings_searchprovider_none'] = 'Disattivata';
$string['settings_searchprovider_serpapi'] = 'Ricerca Google SerpAPI';
$string['settings_searchprovider_keenable'] = 'Keenable';
$string['settings_searchprovider_tavily'] = 'API Tavily Search';
$string['settings_searchprovider_tinysearch'] = 'TinySearch (TinyFish)';
$string['simulator_material_unreadable'] = 'Il materiale selezionato non contiene testo leggibile.';
$string['simulator_select_material'] = 'Seleziona almeno un materiale del corso prima di generare un esercizio di simulazione.';
$string['skills'] = 'Competenze';
$string['studentdashboard'] = 'Dashboard studente';
$string['synchronisematerials'] = 'Sincronizza i materiali del corso';
$string['teacherdashboard'] = 'Dashboard docente';
$string['tutor_analytics_help'] = 'Per compilare il rapporto, apri Strumenti studente > Tutor IA con un account studente e poni una domanda. Poi torna qui o aggiorna la pagina. I normali tentativi dei quiz Moodle compaiono nella Dashboard docente. Le etichette di competenza e difficoltà sono indicatori basati su parole chiave, non voti.';
$string['tutor_analytics_intro'] = 'Questo rapporto riassume le domande a cui il Tutor IA ha risposto in questo corso. Si aggiorna automaticamente dopo le risposte riuscite del tutor.';
$string['tutor_question'] = 'Fai una domanda';

$string['quizgeneratingstatus'] = 'Il tuo quiz è in generazione. Tieni aperta questa pagina e non inviarlo di nuovo.';
$string['quizgeneratinglabel'] = 'Generazione del quiz...';

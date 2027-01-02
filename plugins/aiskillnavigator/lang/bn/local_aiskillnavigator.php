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

$string['ai_empty_response'] = 'AI প্রদানকারী কোনো উত্তর দেয়নি। প্রদানকারীর সেটিংস দেখে আবার চেষ্টা করুন।';
$string['ai_recommendation'] = 'AI সুপারিশের প্রোটোটাইপ';
$string['aiskillnavigator:manageassessments'] = 'AI মূল্যায়ন পরিচালনা করা';
$string['aiskillnavigator:managematerials'] = 'শিক্ষকের AI উপকরণ পরিচালনা করা';
$string['aiskillnavigator:viewstudent'] = 'শিক্ষার্থীর AI টুল ব্যবহার করা';
$string['aiskillnavigator:viewteacher'] = 'শিক্ষকের AI টুল ব্যবহার করা';
$string['aitutor'] = 'AI টিউটর';
$string['apikey'] = 'AI API কী';
$string['apikey_desc'] = 'বাইরের AI প্রদানকারীর API কী।';
$string['assessmentbusy'] = 'এই মূল্যায়নটি হালনাগাদ হচ্ছে। কিছুক্ষণ পর আবার চেষ্টা করুন।';
$string['assessmentchanged'] = 'আপনি উত্তর দেওয়ার সময় মূল্যায়নটি বদলে গেছে। জমা দেওয়ার আগে পাতাটি আবার লোড করুন।';
$string['assessmentquestionslocked'] = 'শিক্ষার্থীরা এই মূল্যায়নে আগেই অংশ নিয়েছে। প্রশ্ন বদলাতে নতুন মূল্যায়ন তৈরি করুন; আগের ফলাফল সংরক্ষিত আছে।';
$string['embeddingmodel'] = 'এমবেডিং মডেল';
$string['embeddingmodel_desc'] = 'RAG এমবেডিং তৈরির মডেল। Ollama-র জন্য: nomic-embed-text। OpenAI-এর জন্য: text-embedding-3-small।';
$string['expiredpracticequiz'] = 'এই অনুশীলন কুইজটি পাওয়া যাচ্ছে না বা এর মেয়াদ শেষ। এই কোর্সে নতুন কুইজ তৈরি করুন।';
$string['flashcards_answer'] = 'উত্তর';
$string['flashcards_backtocourse'] = 'কোর্সে ফিরে যান';
$string['flashcards_course'] = 'কোর্স: {$a}';
$string['flashcards_deckempty'] = 'এই ডেকটি ব্যবহার করা যাবে না।';
$string['flashcards_decklabel'] = 'ডেক';
$string['flashcards_deckopen'] = 'ডেক খুলুন';
$string['flashcards_deckproblem'] = 'ডেক {$a->deck}: {$a->problem}';
$string['flashcards_error_cardstype'] = 'cards ফিল্ডটি একটি JSON অ্যারে হতে হবে।';
$string['flashcards_error_cardtype'] = 'প্রতিটি কার্ড একটি JSON অবজেক্ট হতে হবে ({$a})।';
$string['flashcards_error_decktype'] = 'ডেকটি একটি JSON অবজেক্ট হতে হবে।';
$string['flashcards_error_deckunreadable'] = 'ডেকের ফাইলটি পড়া যাচ্ছে না ({$a})।';
$string['flashcards_error_fieldempty'] = 'একটি আবশ্যক ফিল্ড খালি আছে ({$a})।';
$string['flashcards_error_fieldmissing'] = 'একটি আবশ্যক ফিল্ড নেই ({$a})।';
$string['flashcards_error_fieldtoolong'] = 'একটি ফিল্ড নথিতে দেওয়া সীমার চেয়ে লম্বা ({$a})।';
$string['flashcards_error_fieldtype'] = 'একটি ফিল্ডের ধরন ঠিক নেই ({$a})।';
$string['flashcards_error_invalidjson'] = 'ডেকটি সঠিক JSON নয় ({$a})।';
$string['flashcards_error_nocards'] = 'ডেকে কোনো কার্ড নেই।';
$string['flashcards_error_unknownfield'] = 'ডেকে এমন একটি ফিল্ড আছে যা নথিভুক্ত ফরম্যাটে নেই ({$a})।';
$string['flashcards_hideanswer'] = 'উত্তর লুকান';
$string['flashcards_intro'] = 'নিজের গতিতে উত্তর দেখুন, এক কার্ড থেকে অন্য কার্ডে যান এবং ডেকটি এলোমেলো করুন।';
$string['flashcards_keyboardhint'] = 'নিয়ন্ত্রণগুলোতে যেতে Tab চাপুন। কার্ডের জায়গায় বাম ও ডান তীর কী দিয়ে এক কার্ড থেকে অন্য কার্ডে যাওয়া যায়।';
$string['flashcards_next'] = 'পরের কার্ড';
$string['flashcards_nodecks'] = 'কোনো ফ্ল্যাশকার্ড ডেক নেই।';
$string['flashcards_nodeckshelp'] = 'সাইট অ্যাডমিনিস্ট্রেটর প্লাগইনের flashcards/decks ডিরেক্টরিতে ডেক যোগ করতে পারেন। ডেকের ফরম্যাট community/flashcards/README.md ফাইলে দেওয়া আছে।';
$string['flashcards_previous'] = 'আগের কার্ড';
$string['flashcards_progress'] = '{$a->total}টির মধ্যে {$a->position} নম্বর কার্ড';
$string['flashcards_question'] = 'প্রশ্ন';
$string['flashcards_showanswer'] = 'উত্তর দেখুন';
$string['flashcards_shuffle'] = 'ডেক এলোমেলো করুন';
$string['invalidgeneratedquiz'] = 'প্রদানকারী একটি ত্রুটিপূর্ণ কুইজ পাঠিয়েছে। নতুন কুইজ তৈরি করুন।';
$string['invalidrequestmethod'] = 'এই কাজটি জমা দিতে ফর্মটি ব্যবহার করুন।';
$string['main_gap'] = 'দক্ষতার প্রধান ঘাটতি';
$string['materialsyncbusy'] = 'এই কোর্সটি আগে থেকেই সিঙ্ক হচ্ছে। চলমান কাজটি শেষ হলে আবার চেষ্টা করুন।';
$string['materialsynchronisationhelp'] = 'সিঙ্ক পেছনে চলে এবং এর জন্য Moodle cron লাগে। চলার সময়ও আগের উপকরণগুলো ব্যবহার করা যায়।';
$string['materialsyncqueued'] = 'সিঙ্ক সারিতে রাখা হয়েছে। Moodle cron কোর্সের উপকরণ থেকে লেখা বের করে ইনডেক্স করবে। কাজটি শেষ হলে পাতাটি রিফ্রেশ করুন।';
$string['mindmap_fallbacknotice'] = 'AI ব্যবহারযোগ্য মাইন্ড ম্যাপ দেয়নি, তাই একটি সাধারণ পড়ার টেমপ্লেট দেখানো হচ্ছে। আপনার বিষয় ও বেছে নেওয়া উপকরণ দেখে আবার চেষ্টা করুন। এমন হতেই থাকলে সাইট অ্যাডমিনিস্ট্রেটরকে AI প্রদানকারীর সেটিংস দেখতে বলুন।';
$string['mindmap_fallbacksubtitle'] = 'সাধারণ পড়ার টেমপ্লেট';
$string['mindmap_topic'] = 'মাইন্ড ম্যাপের বিষয়';
$string['mindmapgenerator'] = 'AI মাইন্ড ম্যাপ জেনারেটর';
$string['page_adaptive_review_heading'] = 'অভিযোজিত পুনরালোচনা';
$string['page_adaptive_review_title'] = 'অভিযোজিত পুনরালোচনা';
$string['page_assessment_heading'] = 'AI মূল্যায়ন';
$string['page_assessment_title'] = 'AI মূল্যায়ন';
$string['page_course_builder_heading'] = 'AI কোর্স বিল্ডার';
$string['page_course_builder_title'] = 'AI কোর্স বিল্ডার';
$string['page_flashcards_heading'] = 'ফ্ল্যাশকার্ড';
$string['page_flashcards_title'] = 'ফ্ল্যাশকার্ড';
$string['page_gap_analysis_heading'] = 'AI দিয়ে শেখার ঘাটতি বিশ্লেষণ';
$string['page_gap_analysis_title'] = 'AI দিয়ে শেখার ঘাটতি বিশ্লেষণ';
$string['page_index_heading_1'] = 'AI Skill Navigator';
$string['page_index_heading_2'] = 'AI Skill Navigator';
$string['page_index_title_1'] = 'AI Skill Navigator';
$string['page_index_title_2'] = 'AI Skill Navigator';
$string['page_mindmapgenerator_heading'] = 'AI মাইন্ড ম্যাপ জেনারেটর';
$string['page_mindmapgenerator_title'] = 'AI মাইন্ড ম্যাপ জেনারেটর';
$string['page_simulator_finder_heading'] = 'AI সিমুলেটর ফাইন্ডার';
$string['page_simulator_finder_title'] = 'AI সিমুলেটর ফাইন্ডার';
$string['page_teacher_assessments_heading'] = 'প্রারম্ভিক/চূড়ান্ত পরীক্ষা';
$string['page_teacher_assessments_title'] = 'প্রারম্ভিক/চূড়ান্ত পরীক্ষা';
$string['page_teacher_heading'] = 'শিক্ষকের ড্যাশবোর্ড';
$string['page_teacher_materials_heading'] = 'কোর্সের উপকরণ / RAG';
$string['page_teacher_materials_title'] = 'কোর্সের উপকরণ / RAG';
$string['page_teacher_simulations_heading'] = 'সংরক্ষিত সিমুলেশন';
$string['page_teacher_simulations_title'] = 'সংরক্ষিত সিমুলেশন';
$string['page_teacher_title'] = 'শিক্ষকের ড্যাশবোর্ড';
$string['page_tutor_analytics_heading'] = 'টিউটর বিশ্লেষণ';
$string['page_tutor_analytics_title'] = 'টিউটর বিশ্লেষণ';
$string['page_tutor_heading'] = 'AI টিউটর';
$string['page_tutor_title'] = 'AI টিউটর';
$string['pluginname'] = 'AI Skill Navigator';
$string['privacy:metadata:configured_ai_provider'] = 'সাইট অ্যাডমিনিস্ট্রেটরের ঠিক করা ঐচ্ছিক বাইরের AI প্রদানকারী।';
$string['privacy:metadata:content'] = 'ব্যবহারকারীর দেওয়া বা ফাইল থেকে বের করা বিষয়বস্তু।';
$string['privacy:metadata:courseid'] = 'কোর্সের শনাক্তকারী।';
$string['privacy:metadata:local_aiskillnavigator_ass_att'] = 'শিক্ষকের তৈরি মূল্যায়নে শিক্ষার্থীদের অংশগ্রহণ।';
$string['privacy:metadata:local_aiskillnavigator_assessment'] = 'শিক্ষকের তৈরি প্রারম্ভিক ও চূড়ান্ত মূল্যায়ন।';
$string['privacy:metadata:local_aiskillnavigator_attempt'] = 'AI কুইজে শিক্ষার্থীদের অংশগ্রহণ।';
$string['privacy:metadata:local_aiskillnavigator_chunk'] = 'কোর্সের উপকরণ থেকে তৈরি অনুসন্ধানের অংশ।';
$string['privacy:metadata:local_aiskillnavigator_material'] = 'AI-এর সাহায্যে শেখার জন্য সংরক্ষিত কোর্সের উপকরণ।';
$string['privacy:metadata:local_aiskillnavigator_sim'] = 'সংরক্ষিত সিমুলেটর পরামর্শ ও কার্যক্রম।';
$string['privacy:metadata:local_aiskillnavigator_tutor_sig'] = 'টিউটরকে করা প্রশ্ন ও ব্যবহারের তথ্য।';
$string['privacy:metadata:timecreated'] = 'রেকর্ডটি তৈরির সময়।';
$string['privacy:metadata:timemodified'] = 'রেকর্ডটি শেষবার বদলানোর সময়।';
$string['privacy:metadata:userid'] = 'ব্যবহারকারীর শনাক্তকারী।';
$string['provider'] = 'AI প্রদানকারী';
$string['provider_desc'] = 'প্লাগইনটি যে AI প্রদানকারী ব্যবহার করবে তা বেছে নিন।';
$string['quiz_topic'] = 'কুইজের বিষয়';
$string['quizgenerator'] = 'AI কুইজ জেনারেটর';
$string['recommendations'] = 'সুপারিশ';
$string['settings'] = 'AI Skill Navigator সেটিংস';
$string['settings_allowdestructivecoursebuilder'] = 'AI কোর্স বিল্ডারের ধ্বংসাত্মক কাজের অনুমতি দিন';
$string['settings_allowdestructivecoursebuilder_desc'] = 'বন্ধ থাকলে AI কোর্স বিল্ডার সেকশন তৈরি ও ফাইল যুক্ত করতে পারে, কিন্তু আগের সেকশনের নাম বদলাতে, লুকাতে, সরাতে, অনুলিপি করতে বা মুছতে পারে না।';
$string['settings_apikey'] = 'API কী';
$string['settings_apikey_desc'] = 'কী শুধু Moodle সেটিংসে রাখুন। লোকাল/প্রোটোটাইপ প্রদানকারীর জন্য খালি রাখুন।';
$string['settings_autoblockcourses'] = 'কোর্সে AI Skill Navigator ব্লক নিজে থেকে যোগ করুন';
$string['settings_autoblockcourses_desc'] = 'চালু থাকলে নতুন তৈরি বা হালনাগাদ করা কোর্সে প্লাগইনটি AI Skill Navigator ব্লক যোগ করে। Marketplace/প্রোডাকশন ইনস্টলেশনে এটি ডিফল্টভাবে বন্ধ থাকে।';
$string['settings_autosynccourseresources'] = 'Moodle ইভেন্ট ঘটলে কোর্সের রিসোর্স নিজে থেকে সিঙ্ক করুন';
$string['settings_autosynccourseresources_desc'] = 'চালু থাকলে কোর্সের রিসোর্সে বদল হলে তা AI উপকরণের জন্য নিজে থেকে ইনডেক্স হয়। শিক্ষকের বিষয়বস্তু যেন অপ্রত্যাশিতভাবে প্রক্রিয়া না হয়, তাই এটি ডিফল্টভাবে বন্ধ থাকে।';
$string['settings_customheadersjson'] = 'কাস্টম হেডারের JSON';
$string['settings_customheadersjson_desc'] = 'উদাহরণ: {"Authorization":"Bearer {{apikey}}","Content-Type":"application/json"}';
$string['settings_customheading'] = 'কাস্টম HTTP প্রদানকারী';
$string['settings_customheading_desc'] = 'আপনার প্রদানকারী সরাসরি সমর্থিত না হলেই শুধু এটি ব্যবহার করুন।';
$string['settings_customrequesttemplate'] = 'কাস্টম অনুরোধের JSON টেমপ্লেট';
$string['settings_customrequesttemplate_desc'] = 'যেসব প্লেসহোল্ডার ব্যবহার করা যায়: {{model}}, {{system}}, {{prompt}}, {{max_tokens}}, {{apikey}}।';
$string['settings_customresponsepath'] = 'কাস্টম উত্তরের পাথ';
$string['settings_customresponsepath_desc'] = 'উদাহরণ: choices.0.message.content, candidates.0.content.parts.0.text অথবা _raw।';
$string['settings_embeddingapikey'] = 'এমবেডিংয়ের API কী';
$string['settings_embeddingapikey_desc'] = 'ঐচ্ছিক। খালি থাকলে মূল API কী ব্যবহার হয়।';
$string['settings_embeddingendpoint'] = 'এমবেডিংয়ের এন্ডপয়েন্ট';
$string['settings_embeddingendpoint_desc'] = 'ঐচ্ছিক। Ollama-র জন্য http://host.docker.internal:11434 ব্যবহার করুন। OpenAI-সামঞ্জস্যপূর্ণ API-র জন্য মূল এন্ডপয়েন্ট ব্যবহার করুন।';
$string['settings_embeddingheadersjson'] = 'এমবেডিংয়ের কাস্টম হেডারের JSON';
$string['settings_embeddingheading'] = 'RAG এমবেডিং';
$string['settings_embeddingheading_desc'] = 'কোর্সের উপকরণ / RAG ফিচারের এমবেডিং কনফিগার করুন। নিরাপদ ডিফল্ট মান ব্যবহার করতে ফিল্ডগুলো খালি রাখুন।';
$string['settings_embeddingmodel'] = 'এমবেডিং মডেল';
$string['settings_embeddingmodel_desc'] = 'উদাহরণ: nomic-embed-text, text-embedding-3-small।';
$string['settings_embeddingprovider'] = 'এমবেডিং প্রদানকারী';
$string['settings_embeddingprovider_custom'] = 'কাস্টম HTTP এমবেডিং';
$string['settings_embeddingprovider_ollama'] = 'লোকাল Ollama এমবেডিং';
$string['settings_embeddingprovider_openai'] = 'OpenAI-সামঞ্জস্যপূর্ণ এমবেডিং';
$string['settings_embeddingprovider_same'] = 'চ্যাট প্রদানকারীর একই পরিবার';
$string['settings_embeddingrequesttemplate'] = 'এমবেডিং অনুরোধের কাস্টম টেমপ্লেট';
$string['settings_embeddingrequesttemplate_desc'] = 'যেসব প্লেসহোল্ডার ব্যবহার করা যায়: {{model}}, {{input}}, {{apikey}}।';
$string['settings_embeddingresponsepath'] = 'এমবেডিং উত্তরের কাস্টম পাথ';
$string['settings_embeddingresponsepath_desc'] = 'ডিফল্ট: data.0.embedding';
$string['settings_enablelocalocr'] = 'লোকাল OCR চালু করুন';
$string['settings_enablelocalocr_desc'] = 'চালু থাকলে স্ক্যান করা PDF, সরাসরি ছবির ফাইল এবং PPTX/DOCX-এর ভেতরের ছবি সম্ভব হলে লোকাল OCR দিয়ে প্রক্রিয়া করা হয়।';
$string['settings_enablemathjaxcdn'] = 'বাইরের MathJax CDN চালু করুন';
$string['settings_enablemathjaxcdn_desc'] = 'চালু থাকলে সমীকরণ দেখাতে টিউটরের পাতাগুলো jsDelivr থেকে MathJax লোড করতে পারে। গোপনীয়তা ও অফলাইন প্রোডাকশন ইনস্টলেশনের জন্য এটি ডিফল্টভাবে বন্ধ থাকে।';
$string['settings_endpoint'] = 'এন্ডপয়েন্ট';
$string['settings_endpoint_desc'] = 'Gemini/OpenRouter/OpenAI/Groq/DeepSeek/Ollama-র ডিফল্ট এন্ডপয়েন্ট ব্যবহার করতে খালি রাখুন। কাস্টম HTTP বা সাধারণ OpenAI-সামঞ্জস্যপূর্ণ প্রদানকারীর জন্য এটি আবশ্যক।';
$string['settings_externalaiapproved'] = 'শিক্ষকের উপকরণে বাইরের AI-এর অনুমোদন দিন';
$string['settings_externalaiapproved_desc'] = 'বন্ধ থাকলে কোর্সের উপকরণ কখনোই বাইরের AI প্রদানকারীর কাছে পাঠানো হয় না। লোকাল/প্রোটোটাইপ প্রদানকারীর ওপর এর প্রভাব নেই। এটি চালু থাকলেও প্রতিটি উপকরণের জন্য শিক্ষকের আলাদা অনুমোদন লাগে।';
$string['settings_mainheading'] = 'AI প্রদানকারীর কনফিগারেশন';
$string['settings_mainheading_desc'] = 'প্লাগইনটি যে AI প্রদানকারী ব্যবহার করবে তা কনফিগার করুন। প্রোটোটাইপ মোড বাইরের API কী ছাড়াই চলে এবং ইনস্টলের পর প্রথম পরীক্ষার জন্য এটিই সুপারিশ করা হয়।';
$string['settings_maxuploadbytes'] = 'শিক্ষকের উপকরণ আপলোডের সর্বোচ্চ আকার (বাইট)';
$string['settings_maxuploadbytes_desc'] = 'প্রোডাকশনের ডিফল্ট সীমা 25 MB। আপনার PHP/Moodle আপলোড সীমা ও সার্ভারের মেমরিতে কুলালেই শুধু বাড়ান।';
$string['settings_model'] = 'মডেল';
$string['settings_model_desc'] = 'উদাহরণ: gemini-1.5-flash, deepseek/deepseek-chat, gpt-4o-mini, qwen2.5:3b।';
$string['settings_ocrheading'] = 'লোকাল OCR দিয়ে লেখা বের করা';
$string['settings_ocrheading_desc'] = 'লোকাল OCR দিয়ে প্লাগইনটি স্ক্যান করা PDF এবং PPTX/DOCX-এর ভেতরের ছবি পড়তে পারে। এটি সার্ভার/কনটেইনারের ভেতরের Tesseract/Poppler টুল ব্যবহার করে, বাইরের API নয়।';
$string['settings_ocrlanguages'] = 'OCR-এর ভাষা';
$string['settings_ocrlanguages_desc'] = 'Tesseract-এর ভাষা কোড। ইতালীয় কোর্সের জন্য সুপারিশ: ita+eng।';
$string['settings_ocrmaximagebytes'] = 'OCR-এর জন্য ছবির সর্বোচ্চ আকার (বাইট)';
$string['settings_ocrmaximagebytes_desc'] = 'সময়সীমা যেন পার না হয়, তাই এর চেয়ে বড় ছবি বাদ দেওয়া হয়। ডিফল্ট: 18 MB।';
$string['settings_ocrmaximages'] = 'প্রতি নথিতে OCR করার সর্বোচ্চ ছবি';
$string['settings_ocrmaximages_desc'] = 'PPTX/DOCX থেকে বের করা ছবির সর্বোচ্চ সংখ্যা। মান বেশি হলে কাজ ধীর হয়।';
$string['settings_productionheading'] = 'প্রোডাকশনের নিরাপত্তা';
$string['settings_productionheading_desc'] = 'আসল কোর্সে ব্যবহারের নিরাপত্তা ব্যবস্থা। কোর্সের অনুলিপিতে পরীক্ষা না করলে ধ্বংসাত্মক কাজ বন্ধ রাখুন।';
$string['settings_provider'] = 'প্রদানকারী';
$string['settings_provider_aiapi_network'] = 'AI API (aiapi.network)';
$string['settings_provider_anthropic'] = 'Anthropic Claude API';
$string['settings_provider_custom_http'] = 'কাস্টম HTTP JSON';
$string['settings_provider_deepseek'] = 'DeepSeek API';
$string['settings_provider_desc'] = 'AI অনুরোধ কোথায় পাঠানো হবে তা বেছে নিন।';
$string['settings_provider_gemini'] = 'Google Gemini API';
$string['settings_provider_groq'] = 'Groq API';
$string['settings_provider_mistral'] = 'Mistral API';
$string['settings_provider_ollama'] = 'লোকাল Ollama';
$string['settings_provider_openai'] = 'OpenAI API';
$string['settings_provider_openai_compatible'] = 'সাধারণ OpenAI-সামঞ্জস্যপূর্ণ API';
$string['settings_provider_openrouter'] = 'OpenRouter মাল্টি-LLM গেটওয়ে';
$string['settings_provider_prototype'] = 'প্রোটোটাইপ/ডেমো প্রদানকারী - বাইরে কোনো অনুরোধ যায় না';
$string['settings_requesttimeout'] = 'AI অনুরোধের সময়সীমা (সেকেন্ড)';
$string['settings_requesttimeout_desc'] = 'যেকোনো AI প্রদানকারীর উত্তরের জন্য সর্বোচ্চ অপেক্ষা। ডিফল্ট: 60 সেকেন্ড। মান 10–600 সেকেন্ডের মধ্যে রাখা হয়; ভুল, শূন্য বা ঋণাত্মক মান দিলে ডিফল্ট ব্যবহার হয়। ওয়েব সার্ভার ও প্রক্সির সময়সীমাও বদলাতে হতে পারে।';
$string['settings_searchapikey'] = 'অনুসন্ধানের API কী';
$string['settings_searchapikey_desc'] = 'এই কী কোডে বা GitHub-এ রাখবেন না। শুধু Moodle সেটিংসে রাখুন।';
$string['settings_searchendpoint'] = 'অনুসন্ধানের এন্ডপয়েন্ট';
$string['settings_searchendpoint_desc'] = 'ঐচ্ছিক। বেছে নেওয়া প্রদানকারীর ডিফল্ট এন্ডপয়েন্ট ব্যবহার করতে খালি রাখুন।';
$string['settings_searchheading'] = 'সরাসরি ওয়েব অনুসন্ধান';
$string['settings_searchheading_desc'] = 'ঐচ্ছিক অনুসন্ধান API, যা দিয়ে সিমুলেটর ফাইন্ডার অনলাইন সিমুলেটর/টুল যাচাই করে। আপনার অনুসন্ধান API কী না থাকলে বন্ধ রাখুন।';
$string['settings_searchprovider'] = 'অনুসন্ধান প্রদানকারী';
$string['settings_searchprovider_brave'] = 'Brave Search API';
$string['settings_searchprovider_desc'] = 'AI-এর উপযোগী ওয়েব অনুসন্ধানের জন্য Tavily, স্বাধীন অনুসন্ধানের জন্য Brave, Google-এর মতো ফলাফলের জন্য SerpAPI, অথবা Keenable বা TinySearch ব্যবহার করুন।';
$string['settings_searchprovider_none'] = 'বন্ধ';
$string['settings_searchprovider_serpapi'] = 'SerpAPI Google Search';
$string['settings_searchprovider_keenable'] = 'Keenable';
$string['settings_searchprovider_tavily'] = 'Tavily Search API';
$string['settings_searchprovider_tinysearch'] = 'TinySearch (TinyFish)';
$string['simulator_material_unreadable'] = 'বেছে নেওয়া উপকরণে পড়ার মতো কোনো লেখা নেই।';
$string['simulator_select_material'] = 'সিমুলেটর অনুশীলন তৈরির আগে কোর্সের অন্তত একটি উপকরণ বেছে নিন।';
$string['skills'] = 'দক্ষতা';
$string['studentdashboard'] = 'শিক্ষার্থীর ড্যাশবোর্ড';
$string['synchronisematerials'] = 'কোর্সের উপকরণ সিঙ্ক করুন';
$string['teacherdashboard'] = 'শিক্ষকের ড্যাশবোর্ড';
$string['tutor_analytics_help'] = 'রিপোর্টে তথ্য আনতে শিক্ষার্থীর অ্যাকাউন্ট দিয়ে Student tools > AI Tutor খুলে একটি প্রশ্ন করুন। তারপর এখানে ফিরে আসুন বা পাতাটি রিফ্রেশ করুন। Moodle-এর সাধারণ কুইজে অংশগ্রহণ শিক্ষকের ড্যাশবোর্ডে দেখা যায়। দক্ষতা ও কঠিনতার লেবেল মূল শব্দ দেখে ঠিক করা ইঙ্গিত, নম্বর নয়।';
$string['tutor_analytics_intro'] = 'এই কোর্সে AI টিউটর যেসব প্রশ্নের উত্তর দিয়েছে, এই রিপোর্টে তার সারাংশ আছে। টিউটর সফলভাবে উত্তর দিলে এটি নিজে থেকে হালনাগাদ হয়।';
$string['tutor_question'] = 'একটি প্রশ্ন করুন';

$string['quizgeneratingstatus'] = 'আপনার কুইজ তৈরি হচ্ছে। এই পাতাটি খোলা রাখুন এবং আবার জমা দেবেন না।';
$string['quizgeneratinglabel'] = 'কুইজ তৈরি হচ্ছে...';

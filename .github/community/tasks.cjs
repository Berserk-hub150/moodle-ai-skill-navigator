const topics=[
  ['retrieval-evaluation','Evaluating retrieved passages','distinguish relevance, recall and grounding using a fictional course'],
  ['ocr-basics','OCR for scanned readings','explain image quality, recognition errors and proofreading'],
  ['spaced-practice','Spaced practice','compare review schedules and retrieval practice'],
  ['accessible-quiz','Accessible quiz design','cover alternative text, clear wording and keyboard navigation'],
  ['source-checking','Checking generated answers','verify quotations, claims and missing evidence'],
  ['course-permissions','Course roles and permissions','distinguish enrolment, roles and capabilities'],
  ['quiz-feedback','Formative feedback','give actionable feedback on fictional learner answers'],
  ['data-minimisation','Data minimisation in teaching','use synthetic examples of safe course data handling'],
  ['rubric-design','Assessment rubrics','compare criteria, descriptors and evidence'],
  ['inclusive-writing','Inclusive learning materials','cover readability and inclusive examples'],
  ['chunking','Chunking course texts','cover boundaries, overlap and lost context'],
  ['question-design','Writing distractors','explain common misconceptions with fair answer options'],
  ['mind-maps','Building concept maps','connect course concepts with precise relationship labels'],
  ['learning-objectives','Learning objectives','turn vague intentions into observable outcomes'],
  ['self-assessment','Self-assessment','cover calibration, confidence and reflection'],
  ['course-backup','Course backups','distinguish course content, user data and restore checks']
];
const tasks=topics.map(([slug,title,focus])=>({
  id:'DECK-'+slug,title:'Build a flashcard deck on '+title.toLowerCase(),
  time:'20–35 minutes',file:'community/flashcards/decks/'+slug+'.json',
  prompt:'Write 10–20 original question and answer pairs in English. Use them to '+focus+'. Duplicate the sample card inside the array and replace all placeholders. Avoid student data, copied exam questions and version-specific claims.',
  sample:{title,cards:[{question:'REPLACE_ME',answer:'REPLACE_ME'}]}
}));
module.exports={tasks,project:'AI Skill Navigator',repoName:'moodle-ai-skill-navigator',ci:'ci.yml'};

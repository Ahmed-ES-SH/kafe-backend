<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechnologiesUsedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $technologies = [
            // 🟢 Frontend
            'HTML',
            'CSS',
            'JavaScript',
            'TypeScript',
            'React',
            'Next.js',
            'Vue.js',
            'Nuxt.js',
            'Angular',
            'Tailwind CSS',
            'Bootstrap',
            'SASS',
            'Styled Components',
            'Vite',
            'Webpack',

            // 🔵 Backend
            'PHP',
            'Laravel',
            'Symfony',
            'Node.js',
            'Express.js',
            'NestJS',
            'Python',
            'Django',
            'Flask',
            'Ruby on Rails',
            'ASP.NET Core',
            'Go (Golang)',

            // 🟡 Databases
            'MySQL',
            'PostgreSQL',
            'SQLite',
            'MongoDB',
            'Redis',
            'Firebase Realtime DB',
            'Supabase',

            // 🛠️ DevOps & Tools
            'Docker',
            'Git',
            'GitHub Actions',
            'CI/CD',
            'Nginx',
            'Apache',
            'cPanel',
            'DigitalOcean',
            'Vercel',
            'Netlify',
            'Heroku',

            // 📦 APIs & Auth
            'REST API',
            'GraphQL',
            'JWT',
            'OAuth 2.0',

            // 💻 البرمجة وتطوير الويب
            'تطوير المواقع',
            'تطوير التطبيقات',
            'برمجة باك إند',
            'برمجة فرونت إند',
            'تطوير WordPress',
            'برمجة المتاجر الإلكترونية',
            'برمجة إضافات ووردبريس',
            'برمجة بلوجين وويب سكريبت',

            // 🎨 التصميم والإبداع
            'تصميم واجهات UI/UX',
            'تصميم الشعارات',
            'تصميم الهويات البصرية',
            'تصميم السوشيال ميديا',
            'تصميم المطبوعات',
            'تصميم عروض PowerPoint',
            'تصميم مواقع',
            'تصميم تطبيقات',

            // ✍️ الكتابة والترجمة
            'كتابة المحتوى',
            'الكتابة التقنية',
            'كتابة المقالات',
            'كتابة الإعلانات',
            'إعادة الصياغة',
            'ترجمة',
            'كتابة سير ذاتية',
            'التفريغ الصوتي',

            // 📊 التسويق الإلكتروني
            'إعلانات فيسبوك',
            'إعلانات Google',
            'تحسين محركات البحث (SEO)',
            'تحسين التحويل (CRO)',
            'التسويق عبر البريد الإلكتروني',
            'كتابة المحتوى التسويقي',
            'التسويق عبر السوشيال ميديا',

            // 📈 الإدارة والتحليل
            'إدارة المشاريع',
            'المساعد الافتراضي',
            'إدخال البيانات',
            'تحليل البيانات',
            'أبحاث السوق',
            'إعداد التقارير',

            // 🧠 تعليم وتدريب
            'تدريب لغات',
            'تدريب برمجة',
            'تدريب على أدوات التصميم',
            'إعداد كورسات تعليمية',
            'شرح مناهج أكاديمية',

            // 🔒 أخرى تقنية
            'أمن المعلومات',
            'اختبار البرمجيات (QA)',
            'دعم فني تقني',
            'إدارة السيرفرات',
            'تهيئة المتاجر الإلكترونية',

            // 🧠 Artificial Intelligence & Machine Learning
            'Python',
            'TensorFlow',
            'PyTorch',
            'Keras',
            'Scikit-learn',
            'OpenCV',
            'NLP',
            'YOLO',
            'Computer Vision',
            'HuggingFace Transformers',
            'LangChain',
            'AutoML',
            'Reinforcement Learning',

            // 📊 Data Science & Analysis
            'Pandas',
            'NumPy',
            'Matplotlib',
            'Power BI',
            'Tableau',
            'Excel Advanced',
            'SQL for Data Analysis',
            'Google Data Studio',
            'R Language',
            'Jupyter Notebooks',

            // 🔐 Cybersecurity
            'Wireshark',
            'Metasploit',
            'Kali Linux',
            'Burp Suite',
            'Nmap',
            'Snort',
            'SOC Tools',
            'OWASP',
            'Splunk',
            'SIEM Systems',

            // 🎨 Graphic & Motion Design
            'Adobe Photoshop',
            'Adobe Illustrator',
            'Adobe After Effects',
            'Adobe Premiere Pro',
            'Adobe XD',
            'Figma',
            'Canva',
            'CorelDRAW',
            'InDesign',
            'Blender',
            'Cinema 4D',
            'DaVinci Resolve',
            'Sketch',

            // 🎥 Video & Animation
            'Final Cut Pro',
            'Sony Vegas',
            'Moho',
            'Toon Boom Harmony',
            'Character Animator',
            'Vyond',
            'VideoScribe',
            'Doodly',

            // 🎧 Audio & Music
            'Audacity',
            'FL Studio',
            'Ableton Live',
            'Adobe Audition',
            'GarageBand',
            'Logic Pro X',
            'Reaper',
            'Pro Tools',
            'Auto-Tune',
            'iZotope RX',

            // 🌍 Languages & Translation
            'Google Translate API',
            'Trados',
            'MemoQ',
            'DeepL',
            'Wordfast',
            'Subtitling Tools',
            'Voice-over Tools',

            // 📚 Education & E-learning
            'Moodle',
            'Articulate Storyline',
            'Google Classroom',
            'Zoom',
            'Microsoft Teams',
            'Kahoot!',
            'Loom',
            'Screencast-O-Matic',

            // 🧾 Business, Admin & Accounting
            'QuickBooks',
            'Xero',
            'Zoho Books',
            'Microsoft Excel',
            'Trello',
            'Asana',
            'ClickUp',
            'Notion',
            'Slack',
            'Jira',
            'Airtable',
            'SAP',

            // 🎮 Game Development
            'Unity',
            'Unreal Engine',
            'Godot',
            'C#',
            'C++',
            'Blender (for game assets)',
            'GDevelop',
            'GameMaker Studio',

            // 📢 Digital Marketing
            'Google Ads',
            'Facebook Ads Manager',
            'HubSpot',
            'Mailchimp',
            'SEMrush',
            'Ahrefs',
            'Hootsuite',
            'Buffer',
            'Google Analytics',
            'Surfer SEO',
            'Yoast SEO',

            // ✍️ Writing & Publishing
            'Grammarly',
            'Hemingway Editor',
            'Scrivener',
            'Google Docs',
            'Notion',
            'WordPress (كمحرر فقط)',
            'Medium',
            'Quillbot',
            'ChatGPT',


            // 🧠 AI & Data (متقدمة)
            'FastAI',
            'MLflow',
            'DVC',
            'ONNX',
            'Apache Spark',
            'Google Vertex AI',
            'Amazon SageMaker',
            'DataRobot',
            'LightGBM',
            'XGBoost',
            'CatBoost',

            // 📊 Big Data & Cloud Analytics
            'Apache Kafka',
            'Apache Hadoop',
            'Google BigQuery',
            'AWS Glue',
            'Snowflake',
            'Looker',
            'Redshift',
            'Azure Synapse Analytics',
            'Databricks',
            'Presto',

            // 🔐 Cybersecurity (متقدمة)
            'Tshark',
            'OpenVAS',
            'Nikto',
            'Hydra',
            'John the Ripper',
            'Hashcat',
            'Suricata',
            'Maltego',
            'Cuckoo Sandbox',
            'CyberChef',

            // 🎨 Design & Animation (أدوات جديدة)
            'Affinity Designer',
            'Affinity Photo',
            'Krita',
            'Paint Tool SAI',
            'Gravit Designer',
            'Pencil2D',
            'Synfig Studio',
            'Lottie',
            'Spline',
            'Adobe Character Animator',

            // 🎥 Audio & Podcast Tools
            'Anchor.fm',
            'Soundtrap',
            'Zencastr',
            'Descript',
            'Auphonic',
            'Cleanfeed',
            'Spreaker Studio',
            'Buzzsprout',
            'Podcastle',
            'Boom 3D',

            // 🧾 إدارة أعمال ومهام
            'Basecamp',
            'Monday.com',
            'Wrike',
            'Todoist',
            'Bitrix24',
            'Pipefy',
            'Miro',
            'Lucidchart',
            'Fellow.app',
            'Clockify',

            // 🌍 لغات ومهارات تحرير لغوي
            'Antidote',
            'ProZ',
            'Ginger Software',
            'LanguageTool',
            'Smartcat',
            'Linguee',
            'Reverso Context',
            'Kapwing (subtitling)',
            'Amara (subtitling)',
            'Voice123',

            // 🎮 Game Development (متقدمة أو ثانوية)
            'Construct 3',
            'RPG Maker',
            'CryEngine',
            'Photon Engine',
            'PlayCanvas',
            'Tiled Map Editor',
            'Piskel',
            'ASEPRITE',
            'MagicaVoxel',
            'Spine 2D',

            // 🧠 تعليم وأدوات تعليمية متقدمة
            'Tinkercad',
            'Thinglink',
            'Nearpod',
            'Edmodo',
            'Edpuzzle',
            'Prezi',
            'Padlet',
            'Quizizz',
            'Google Jamboard',
            'ClassDojo',

            // 📢 تسويق رقمي متقدم
            'Unbounce',
            'Instapage',
            'ClickFunnels',
            'Ubersuggest',
            'Crazy Egg',
            'Hotjar',
            'LeadPages',
            'AdEspresso',
            'Drip',
            'Moz Pro',

            // ✍️ كتابات وأدوات ذكية
            'INK for All',
            'Writesonic',
            'Rytr',
            'Copy.ai',
            'Jasper (Jarvis)',
            'Sudowrite',
            'AI Dungeon (للإبداع)',
            'NovelAI',
            'Wordtune',
            'Text Blaze',

            // 🧠 الذكاء الاصطناعي وتعلم الآلة
            'تحليل الصور باستخدام OpenCV',
            'معالجة اللغة الطبيعية (NLP)',
            'النماذج التحويلية (Transformers)',
            'التعلم المعزز (Reinforcement Learning)',
            'التعلم العميق باستخدام TensorFlow',
            'النمذجة باستخدام PyTorch',
            'تحليل البيانات باستخدام Scikit-learn',
            'FastAI',
            'MLflow',
            'AutoML',
            'LightGBM',
            'CatBoost',

            // 📊 البيانات والتحليلات
            'تحليل البيانات باستخدام Excel',
            'لوحات البيانات باستخدام Power BI',
            'تحليل مرئي باستخدام Tableau',
            'Jupyter Notebooks',
            'SQL لتحليل البيانات',
            'Google Data Studio',
            'Apache Spark',
            'تحليل البيانات السحابية باستخدام BigQuery',
            'Snowflake',
            'Databricks',
            'Presto',

            // 🔐 الأمن السيبراني
            'تحليل الشبكات باستخدام Wireshark',
            'اختبار الاختراق باستخدام Metasploit',
            'Kali Linux',
            'أمن التطبيقات باستخدام OWASP',
            'أدوات SOC وتحليل السجلات',
            'التحليل الجنائي باستخدام CyberChef',
            'Cuckoo Sandbox',
            'OpenVAS',
            'Burp Suite',
            'Nmap',
            'Hashcat',
            'Suricata',
            'Maltego',

            // 🎨 التصميم والرسوميات
            'تصميم باستخدام Adobe Photoshop',
            'تصميم شعارات باستخدام Adobe Illustrator',
            'الموشن جرافيك باستخدام After Effects',
            'تصميم واجهات UI/UX باستخدام Figma',
            'تصميم سوشيال ميديا باستخدام Canva',
            'التصميم الاحترافي باستخدام Affinity Designer',
            'تصميم الرسوم التوضيحية باستخدام Krita',
            'تحريك ثنائي الأبعاد باستخدام Synfig Studio',
            'تصميم شخصيات كرتونية باستخدام Character Animator',
            'Spline',
            'Lottie',

            // 🎥 تحرير الفيديو والمونتاج
            'تحرير الفيديو باستخدام Adobe Premiere Pro',
            'مونتاج احترافي باستخدام Final Cut Pro',
            'تحرير باستخدام Sony Vegas',
            'DaVinci Resolve',
            'Moho',
            'Toon Boom Harmony',
            'VideoScribe',
            'Doodly',
            'Descript',
            'Kapwing',
            'Veed.io',

            // 🎧 الصوت والموسيقى
            'تحرير الصوت باستخدام Audacity',
            'إنتاج الموسيقى باستخدام FL Studio',
            'مونتاج صوت باستخدام Adobe Audition',
            'Reaper',
            'Auto-Tune',
            'iZotope RX',
            'Anchor.fm',
            'Zencastr',
            'Buzzsprout',
            'Podcastle',

            // 📚 التعليم والتدريب
            'إعداد كورسات باستخدام Articulate Storyline',
            'نظام إدارة التعلم Moodle',
            'التدريس باستخدام Google Classroom',
            'التفاعل الدراسي باستخدام Kahoot!',
            'الشرح التفاعلي باستخدام Loom',
            'Quizizz',
            'Padlet',
            'Tinkercad',
            'Jamboard',
            'Thinglink',
            'Edpuzzle',
            'Nearpod',

            // 🧾 إدارة الأعمال والفرق
            'إدارة المشاريع باستخدام Trello',
            'تنظيم الفرق باستخدام Asana',
            'إدارة المهام باستخدام ClickUp',
            'إدارة الموارد باستخدام Notion',
            'المراسلة الفورية باستخدام Slack',
            'جدولة الوقت باستخدام Clockify',
            'Basecamp',
            'Wrike',
            'Pipefy',
            'Lucidchart',
            'Fellow.app',

            // 🌍 الترجمة واللغات
            'الترجمة باستخدام Trados',
            'أدوات الترجمة باستخدام MemoQ',
            'التحرير اللغوي باستخدام Grammarly',
            'Voice-over',
            'Subtitling Tools',
            'Ginger Software',
            'Smartcat',
            'Linguee',
            'Amara',
            'ProZ',

            // 📢 التسويق الرقمي
            'إعلانات Google Ads',
            'إعلانات فيسبوك Facebook Ads',
            'إدارة الحملات عبر HubSpot',
            'تحسين محركات البحث (SEO)',
            'تحليل الأداء باستخدام Google Analytics',
            'تحسين التحويل باستخدام Hotjar',
            'تحسين الصفحات باستخدام Unbounce',
            'ClickFunnels',
            'Drip',
            'Ubersuggest',
            'Moz Pro',

            // ✍️ الكتابة والتحرير
            'كتابة المحتوى التسويقي',
            'كتابة فنية تقنية',
            'إعادة صياغة النصوص',
            'التدقيق اللغوي',
            'تحسين النص باستخدام Hemingway',
            'كتابة قصص باستخدام Sudowrite',
            'كتابة إبداعية باستخدام Jasper',
            'كتابة مقالات باستخدام Copy.ai',
            'تنظيم الأفكار باستخدام Scrivener',
            'Wordtune',
            'Writesonic',

            // 🎮 تطوير الألعاب
            'تطوير ألعاب باستخدام Unity',
            'Unreal Engine',
            'Godot',
            'Construct 3',
            'GameMaker Studio',
            'CryEngine',
            'PlayCanvas',
            'Tiled Map Editor',
            'MagicaVoxel',
            'Spine 2D',
            'RPG Maker',
        ];


        foreach ($technologies as $technology) {
            $category = Category::inRandomOrder()->first();
            DB::table('technologies_useds')->insert([
                'title' => $technology,
                'category_id' => $category->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

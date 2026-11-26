<?php
declare(strict_types=1);

function initializeLanguage(): void
{
    $requestedLanguage = $_GET['lang'] ?? null;
    if (is_string($requestedLanguage) && in_array($requestedLanguage, ['en', 'ar'], true)) {
        setcookie('eduvia_lang', $requestedLanguage, [
            'expires' => time() + (365 * 24 * 60 * 60),
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE['eduvia_lang'] = $requestedLanguage;
    }
}

initializeLanguage();

function currentLanguage(): string
{
    return isset($_COOKIE['eduvia_lang']) && $_COOKIE['eduvia_lang'] === 'ar' ? 'ar' : 'en';
}

function isArabic(): bool
{
    return currentLanguage() === 'ar';
}

function languageUrl(string $language): string
{
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $urlParts = parse_url($requestUri);
    $path = $_SERVER['SCRIPT_NAME'] ?? '/';
    if (!is_string($path) || $path === '' || $path[0] !== '/' || substr($path, 0, 2) === '//') {
        $path = '/';
    }
    $query = [];
    if (isset($urlParts['query'])) {
        parse_str($urlParts['query'], $query);
    }

    unset($query['lang']);
    $query['lang'] = in_array($language, ['en', 'ar'], true) ? $language : 'en';

    return $path . '?' . http_build_query($query);
}

function t(string $text): string
{
    static $translations = [
        'Learn with clarity' => 'تعلّم بوضوح',
        'Explore thoughtful educational articles and practical guides at EDUVIA.' => 'اقرأ مقالات تعليمية وأدلة عملية على EDUVIA.',
        'About EDUVIA' => 'عن EDUVIA',
        'EDUVIA Admin' => 'إدارة EDUVIA',
        'Learning resource' => 'مورد تعليمي',
        'Dashboard' => 'لوحة التحكم',
        'Categories' => 'التصنيفات',
        'Add category' => 'إضافة تصنيف',
        'Posts' => 'المقالات',
        'Create post' => 'إضافة مقال',
        'EDUVIA Admin' => 'إدارة EDUVIA',
        'LEARN WITH CLARITY' => 'تعلّم بوضوح',
        'ADMINISTRATION' => 'الإدارة',
        'EDUVIA home' => 'الصفحة الرئيسية لـ EDUVIA',
        'Language' => 'اللغة',
        'Toggle navigation' => 'فتح قائمة التنقل',
        'Home' => 'الرئيسية',
        'About' => 'عن الموقع',
        'Explore resources' => 'تصفّح المقالات',
        'Useful learning, without the noise' => 'محتوى تعليمي مفيد وواضح',
        'Find something useful to ' => 'اعثر على شيء مفيد ',
        'learn today.' => 'لتتعلمه اليوم.',
        'Browse clear articles on studying, science, and well-being, written to help you understand a topic and put it to work.' => 'اقرأ مقالات واضحة عن الدراسة والعلوم والصحة، واستفد منها في دراستك وحياتك اليومية.',
        'Browse learning resources' => 'تصفّح المقالات التعليمية',
        'About the project' => 'عن المشروع',
        'A growing library for lifelong learners' => 'مكتبة تعليمية للطلاب والمهتمين بالتعلّم',
        'A little learning,' => 'خطوة صغيرة في التعلّم،',
        'every day.' => 'كل يوم.',
        'LATEST ARTICLES' => 'أحدث المقالات',
        'Recently added ' => 'أُضيفت ',
        'resources.' => 'مؤخرًا.',
        'Practical notes and short guides you can read in one sitting.' => 'ملاحظات وأدلة قصيرة يمكنك قراءتها في وقت قصير.',
        'Fresh learning, just for you' => 'محتوى تعليمي جديد',
        'Your next favorite read is on its way.' => 'ستجد هنا مقالات جديدة قريبًا.',
        'There are no published resources yet. Check back soon.' => 'لا توجد مقالات منشورة حاليًا. تفقد الصفحة لاحقًا.',
        'Read the article' => 'اقرأ المقال',
        'STAY CURIOUS' => 'واصل التعلّم',
        'Make room for a new idea.' => 'اكتشف فكرة جديدة.',
        'Every great journey starts with a question.' => 'كل تعلّم يبدأ بسؤال.',
        'Explore the library' => 'تصفّح المكتبة',
        'A place to grow' => 'مساحة للتعلّم',
        'A small place for ' => 'مساحة بسيطة من أجل ',
        'useful learning.' => 'تعلّم مفيد.',
        'EDUVIA collects short educational articles in one simple library. It is built for students who want clear explanations and practical ideas without having to search several places.' => 'يجمع EDUVIA مقالات تعليمية قصيرة في مكتبة واحدة. صُمم للطلاب الذين يبحثون عن شرح واضح وأفكار عملية دون الحاجة إلى البحث في مواقع كثيرة.',
        'OUR PURPOSE' => 'هدفنا',
        'Keep learning material clear and easy to reach.' => 'محتوى تعليمي واضح وسهل الوصول.',
        'The site is organized around a few straightforward categories. Articles are kept short enough to fit into a study break, while still giving enough detail to understand the topic.' => 'تنظم المقالات ضمن تصنيفات بسيطة. وهي قصيرة لتناسب وقت الاستراحة، مع تقديم معلومات كافية لفهم الموضوع.',
        'Administrators can add categories and articles, publish or save drafts, and remove outdated resources. Visitors only see published articles.' => 'يمكن للمسؤول إضافة التصنيفات والمقالات، ونشر المقال أو حفظه كمسودة، وحذف المحتوى القديم. تظهر للزوار المقالات المنشورة فقط.',
        'Stay curious' => 'حافظ على فضولك',
        'Good learning starts with asking better questions.' => 'يبدأ التعلّم الجيد بطرح أسئلة مفيدة.',
        'Find your path' => 'اختر طريقك',
        'Explore ideas in a way that fits your own journey.' => 'اكتشف الأفكار بالطريقة التي تناسبك.',
        'Grow together' => 'نتعلّم معًا',
        'Knowledge is more powerful when it is shared.' => 'تزداد قيمة المعرفة عندما نتشاركها.',
        'YOUR NEXT STEP' => 'خطوتك التالية',
        'There is always more to discover.' => 'هناك دائمًا ما يستحق الاكتشاف.',
        'Pick a subject and let curiosity lead.' => 'اختر موضوعًا وابدأ التعلّم.',
        'Browse resources' => 'تصفّح المقالات',
        'A welcoming space for curious minds and lifelong learners.' => 'مساحة للطلاب ولكل من يحب التعلّم.',
        'About EDUVIA' => 'عن EDUVIA',
        'Learning resources' => 'المقالات التعليمية',
        'EDUVIA. Made for curious minds.' => 'EDUVIA. مساحة للتعلّم.',
        'EDUVIA. Made for curious minds.' => 'EDUVIA. مساحة للتعلّم.',
        'Admin' => 'الإدارة',
        'Back to learning resources' => 'العودة إلى المقالات',
        'Library connection needed' => 'تعذر الاتصال بالمكتبة',
        'We couldn\'t load this resource.' => 'تعذر تحميل المقال.',
        'Please try again shortly.' => 'حاول مرة أخرى بعد قليل.',
        'Article not found.' => 'المقال غير موجود.',
        'This link may be incorrect, or the article may no longer be published. You can browse the other available resources instead.' => 'قد يكون الرابط غير صحيح، أو لم يعد المقال منشورًا. يمكنك تصفّح المقالات الأخرى.',
        'Browse articles' => 'تصفّح المقالات',
        'An EDUVIA learning resource' => 'مقال تعليمي من EDUVIA',
        'Keep learning. Keep wondering.' => 'واصل التعلّم وطرح الأسئلة.',
        'The learning library is not connected yet. Start MySQL and import database.sql to get started.' => 'تعذر الاتصال بقاعدة البيانات. شغّل MySQL واستورد ملف database.sql للبدء.',
        'Learning resources are temporarily unavailable. Please try again shortly.' => 'المقالات غير متاحة مؤقتًا. حاول مرة أخرى بعد قليل.',
        'Dashboard | EDUVIA Admin' => 'لوحة التحكم | إدارة EDUVIA',
        'Categories | EDUVIA Admin' => 'التصنيفات | إدارة EDUVIA',
        'Add category | EDUVIA Admin' => 'إضافة تصنيف | إدارة EDUVIA',
        'Posts | EDUVIA Admin' => 'المقالات | إدارة EDUVIA',
        'Create post | EDUVIA Admin' => 'إضافة مقال | إدارة EDUVIA',
        'Workspace' => 'مساحة العمل',
        'Dashboard' => 'لوحة التحكم',
        'Posts' => 'المقالات',
        'Categories' => 'التصنيفات',
        'Website' => 'الموقع',
        'Admin navigation' => 'قائمة الإدارة',
        'Public website' => 'الموقع العام',
        'View website' => 'عرض الموقع',
        'Student Learning Hub' => 'منصة تعليمية للطلاب',
        'Administrator' => 'المسؤول',
        'Toggle admin menu' => 'فتح قائمة الإدارة',
        'Dashboard overview' => 'نظرة عامة',
        'Welcome back. Here\'s what\'s happening in your learning library.' => 'مرحبًا بعودتك. إليك ملخص مكتبتك التعليمية.',
        'New post' => 'مقال جديد',
        'Total posts' => 'إجمالي المقالات',
        'Total categories' => 'إجمالي التصنيفات',
        'Recent posts' => 'أحدث المقالات',
        'View all' => 'عرض الكل',
        'Connect your database' => 'اتصل بقاعدة البيانات',
        'Start MySQL and import database.sql.' => 'شغّل MySQL واستورد ملف database.sql.',
        'No posts yet' => 'لا توجد مقالات بعد',
        'Create your first learning resource.' => 'أضف أول مقال تعليمي.',
        'Write, organize, and manage your learning resources.' => 'أضف مقالاتك ونظّمها وأدرها.',
        'Title' => 'العنوان',
        'Category' => 'التصنيف',
        'Status' => 'الحالة',
        'Quick actions' => 'إجراءات سريعة',
        'Create a post' => 'إضافة مقال',
        'Share a new learning resource' => 'أضف محتوى تعليميًا جديدًا',
        'Add a category' => 'إضافة تصنيف',
        'Organize your learning library' => 'نظّم مكتبتك التعليمية',
        'View public website' => 'عرض الموقع العام',
        'See published resources' => 'عرض المقالات المنشورة',
        'Keep learning resources organized and easy to explore.' => 'نظّم المقالات لتسهيل تصفحها.',
        'Category created successfully.' => 'تمت إضافة التصنيف بنجاح.',
        'Category ID' => 'رقم التصنيف',
        'Category name' => 'اسم التصنيف',
        'No categories yet' => 'لا توجد تصنيفات بعد',
        'Add a category before publishing a post.' => 'أضف تصنيفًا قبل نشر مقال.',
        'Add a category' => 'إضافة تصنيف',
        'Create a category to organize related learning resources.' => 'أنشئ تصنيفًا لتنظيم المقالات ذات الصلة.',
        'Back to categories' => 'العودة إلى التصنيفات',
        'Enter a category name.' => 'أدخل اسم التصنيف.',
        'Category names must be 100 characters or fewer.' => 'يجب ألا يتجاوز اسم التصنيف 100 حرف.',
        'Your form session expired. Please submit the form again.' => 'انتهت صلاحية النموذج. أعد إرسال البيانات.',
        'The category could not be saved. Please try again.' => 'تعذر حفظ التصنيف. حاول مرة أخرى.',
        'e.g. Study Skills' => 'مثال: مهارات الدراسة',
        'Choose a short, clear name that helps learners find related resources.' => 'اختر اسمًا واضحًا يساعد على العثور على المقالات المناسبة.',
        'Create category' => 'إنشاء التصنيف',
        'Cancel' => 'إلغاء',
        'Posts' => 'المقالات',
        'Write, organize, and manage your learning resources.' => 'أضف مقالاتك ونظّمها وأدرها.',
        'Create post' => 'إضافة مقال',
        'The post was deleted.' => 'تم حذف المقال.',
        'That post was not found or has already been deleted.' => 'المقال غير موجود أو سبق حذفه.',
        'The delete request was invalid. Select a post and try again.' => 'طلب الحذف غير صالح. اختر مقالًا وحاول مرة أخرى.',
        'The delete request expired. Please try again.' => 'انتهت صلاحية طلب الحذف. حاول مرة أخرى.',
        'Posts can only be deleted using the delete form.' => 'يجب حذف المقال من خلال النموذج المخصص.',
        'Post created successfully.' => 'تمت إضافة المقال بنجاح.',
        'Actions' => 'الإجراءات',
        'Delete' => 'حذف',
        'Delete this post? This action cannot be undone.' => 'هل تريد حذف هذا المقال؟ لا يمكن التراجع عن هذا الإجراء.',
        'Manage posts' => 'إدارة المقالات',
        'Manage Posts' => 'إدارة المقالات',
        'Share a new idea with the EDUVIA learning community.' => 'أضف مقالًا جديدًا إلى مكتبة EDUVIA.',
        'Back to posts' => 'العودة إلى المقالات',
        'Create a category before adding a post.' => 'أنشئ تصنيفًا قبل إضافة مقال.',
        'Post title' => 'عنوان المقال',
        'Give your learning resource a clear title' => 'اكتب عنوانًا واضحًا للمقال',
        'Post content' => 'محتوى المقال',
        'Write the full learning resource here...' => 'اكتب محتوى المقال هنا...',
        'Plain text is supported. Line breaks are preserved on the published article.' => 'اكتب النص مباشرةً. ستظهر فواصل الأسطر في المقال المنشور.',
        'Select a category' => 'اختر تصنيفًا',
        'Published' => 'منشور',
        'Draft' => 'مسودة',
        'Save post' => 'حفظ المقال',
        'Enter both a post title and its content.' => 'أدخل عنوان المقال ومحتواه.',
        'Post titles must be 255 characters or fewer.' => 'يجب ألا يتجاوز عنوان المقال 255 حرفًا.',
        'Post content must be 65,535 characters or fewer.' => 'محتوى المقال طويل جدًا.',
        'Choose a valid category.' => 'اختر تصنيفًا صالحًا.',
        'Choose either Published or Draft as the post status.' => 'اختر حالة المقال: منشور أو مسودة.',
        'The post could not be saved. Please try again.' => 'تعذر حفظ المقال. حاول مرة أخرى.',
        'Give your learning resource a clear title' => 'اكتب عنوانًا واضحًا للمقال',
        'Write the full learning resource here...' => 'اكتب محتوى المقال هنا...',
        'Plain text is supported. Line breaks are preserved on the published article.' => 'اكتب النص مباشرةً. ستظهر فواصل الأسطر في المقال المنشور.',
        'Select a category' => 'اختر تصنيفًا',
        'Share a new learning resource' => 'أضف محتوى تعليميًا جديدًا',
        'Organize your learning library' => 'نظّم مكتبتك التعليمية',
        'View public website' => 'عرض الموقع العام',
        'See published resources' => 'عرض المقالات المنشورة',
        'Add a category before publishing a post.' => 'أضف تصنيفًا قبل نشر مقال.',
        'Category created successfully.' => 'تمت إضافة التصنيف بنجاح.',
        'Post created successfully.' => 'تمت إضافة المقال بنجاح.',
        'Delete this post? This action cannot be undone.' => 'هل تريد حذف هذا المقال؟ لا يمكن التراجع عن هذا الإجراء.',
        'The post was deleted.' => 'تم حذف المقال.',
        'That post was not found or has already been deleted.' => 'المقال غير موجود أو سبق حذفه.',
        'The delete request was invalid. Select a post and try again.' => 'طلب الحذف غير صالح. اختر مقالًا وحاول مرة أخرى.',
        'The delete request expired. Please try again.' => 'انتهت صلاحية طلب الحذف. حاول مرة أخرى.',
        'Posts can only be deleted using the delete form.' => 'يجب حذف المقال من خلال النموذج المخصص.',
        'Categories are temporarily unavailable.' => 'التصنيفات غير متاحة مؤقتًا.',
        'Posts are temporarily unavailable.' => 'المقالات غير متاحة مؤقتًا.',
        'Dashboard information is temporarily unavailable.' => 'معلومات لوحة التحكم غير متاحة مؤقتًا.',
        'Category not found' => 'التصنيف غير موجود',
        'Study Skills' => 'مهارات الدراسة',
        'Science & Technology' => 'العلوم والتقنية',
        'Learning & Wellbeing' => 'التعلّم والصحة',
        'Programming' => 'البرمجة',
        'Web Development' => 'تطوير الويب',
        'Build a Study Routine That Actually Works' => 'كيف تبني روتينًا دراسيًا يناسبك',
        'The Power of Retrieval Practice' => 'التعلّم عن طريق استرجاع المعلومات',
        'How to Think Like a Scientist' => 'كيف يفكر العلماء؟',
        'Small Breaks, Better Focus' => 'استراحات قصيرة وتركيز أفضل',
        'A study routine works better when it fits the time you actually have. Choose a regular time, set one small task, and work for a clear block of time. Twenty to forty minutes is enough for a short review or a difficult problem.' . "\n\n" . 'Take a short break, then decide what you will work on next. At the end of the week, keep the sessions that helped and change the ones you kept skipping. A plan you can repeat is more useful than a packed timetable.' => 'ينجح الروتين الدراسي عندما يناسب وقتك فعلًا. اختر وقتًا ثابتًا ومهمة صغيرة، وخصص لها فترة محددة. تكفي عشرون إلى أربعين دقيقة لمراجعة سريعة أو حل مسألة صعبة.' . "\n\n" . 'خذ استراحة قصيرة، ثم حدد ما ستدرسه بعدها. في نهاية الأسبوع، كرر الأوقات التي ساعدتك وعدّل الأوقات التي لم تناسبك. الخطة القابلة للاستمرار أفضل من جدول مزدحم.',
        'Closed-book recall is a useful way to check what you remember. After studying a topic, put your notes aside and explain it in your own words or answer a few questions.' . "\n\n" . 'Mark the points you struggled to remember, check the notes, and return to those points later. This also shows you which parts need another look instead of giving you a false sense of familiarity.' => 'يساعدك استرجاع المعلومات دون فتح الكتاب على معرفة ما تتذكره فعلًا. بعد دراسة موضوع، أغلق ملاحظاتك واشرحه بكلماتك أو أجب عن بعض الأسئلة.' . "\n\n" . 'دوّن النقاط التي صعب عليك تذكرها، ثم راجعها وعد إليها لاحقًا. بهذه الطريقة تعرف ما يحتاج إلى مراجعة بدلًا من الاكتفاء بالشعور بأن الموضوع مألوف.',
        'Scientific thinking starts with careful observation. Describe what you see, separate it from an assumption, and turn the question into something that can be tested.' . "\n\n" . 'Make an explanation, write down what result would support it, and compare that expectation with evidence. If the result is different, review the explanation. A result that changes your answer is still useful.' => 'يبدأ التفكير العلمي بالملاحظة الدقيقة. صف ما تراه، وميّز بين الملاحظة والافتراض، ثم حوّل سؤالك إلى أمر يمكن اختباره.' . "\n\n" . 'اقترح تفسيرًا، وحدد النتيجة التي تتوقعها، ثم قارنها بالأدلة. إذا اختلفت النتيجة، راجع تفسيرك. فالنتيجة التي تغيّر رأيك تظل مفيدة.',
        'It is normal for attention to drop during a long study session. A short break can help you start the next task with a clearer mind.' . "\n\n" . 'Use the break to stand, stretch, drink water, or look away from the screen. Avoid opening a feed you may spend too long in. Before returning, decide the exact first step you will take.' => 'من الطبيعي أن يقل تركيزك خلال جلسة دراسة طويلة. تساعدك استراحة قصيرة على بدء المهمة التالية بذهن أصفى.' . "\n\n" . 'استغل الاستراحة للوقوف أو التمدد أو شرب الماء أو إراحة عينيك من الشاشة. وحاول ألا تفتح تطبيقًا قد يطيل الاستراحة. قبل العودة، حدد أول خطوة ستقوم بها.',
    ];

    if (currentLanguage() === 'ar' && isset($translations[$text])) {
        return $translations[$text];
    }

    return $text;
}

function localizePost(array $post): array
{
    if (!isArabic()) {
        return $post;
    }

    $post['title'] = t((string) ($post['title'] ?? ''));
    $post['content'] = t((string) ($post['content'] ?? ''));
    if (isset($post['category_name'])) {
        $post['category_name'] = t((string) $post['category_name']);
    }

    return $post;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function excerpt(string $content, int $length = 150): string
{
    $content = trim((string) preg_replace('/\s+/', ' ', strip_tags($content)));
    if (mb_strlen($content, 'UTF-8') <= $length) {
        return $content;
    }

    return rtrim(mb_substr($content, 0, $length, 'UTF-8')) . '…';
}

function csrfToken(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $submittedToken = $_POST['csrf_token'] ?? '';
    return is_string($submittedToken)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submittedToken);
}

function validId($value): ?int
{
    if (!is_int($value) && !is_string($value)) {
        return null;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

CREATE TABLE IF NOT EXISTS site_settings (
  setting_key VARCHAR(120) PRIMARY KEY,
  setting_value TEXT NULL
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS answers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  category VARCHAR(120) NOT NULL,
  excerpt TEXT NOT NULL,
  body LONGTEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS devotionals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  category VARCHAR(120) NOT NULL,
  excerpt TEXT NOT NULL,
  body LONGTEXT NOT NULL,
  cover_image VARCHAR(255) NULL,
  reading_time VARCHAR(50) NOT NULL DEFAULT '5 min read',
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS youth_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  audience VARCHAR(120) NOT NULL,
  excerpt TEXT NOT NULL,
  body LONGTEXT NOT NULL,
  cover_image VARCHAR(255) NULL,
  reading_time VARCHAR(50) NOT NULL DEFAULT '4 min read',
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bible_resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  author VARCHAR(180) NULL,
  format_label VARCHAR(80) NOT NULL DEFAULT 'Book',
  short_description TEXT NOT NULL,
  description LONGTEXT NOT NULL,
  cover_image VARCHAR(255) NULL,
  download_file VARCHAR(255) NULL,
  purchase_url VARCHAR(500) NULL,
  button_label VARCHAR(120) NOT NULL DEFAULT 'Get the Book',
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prayer_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NULL,
  email VARCHAR(180) NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS question_submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NULL,
  email VARCHAR(180) NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS testimony_submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(180) NULL,
  message TEXT NOT NULL,
  requested_public TINYINT(1) NOT NULL DEFAULT 0,
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  topics TEXT NULL,
  frequency VARCHAR(30) NOT NULL DEFAULT 'immediate',
  token VARCHAR(80) NULL UNIQUE,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  confirmed_at DATETIME NULL,
  last_digest_sent_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (name, email, password_hash)
VALUES ('Admin', 'admin@christwalk.local', '$2y$12$nR1/TjFgJvrcMs4.qW0R9udBlSvF.MqNK1pfqYds8sC7TlC54HMRG')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('hero_eyebrow', 'Welcome to The Christ Walk'),
('hero_title', 'A quiet, beautiful place to meet the truth of God with an open heart.'),
('hero_text', 'Come in and take your time. Read a Bible answer. Sit with a devotional. Send a prayer request. Share a testimony. Whether you are strong in faith or simply trying to find your footing again, you are welcome here.'),
('hero_note_title', 'Start here'),
('hero_note_text', 'You can begin with Jesus, salvation, prayer, faith, or everyday Christian living.'),
('hero_image', 'assets/images/hero-home-large.png'),
('hero_badge_one', 'Bible answers'),
('hero_badge_two', 'Daily devotionals'),
('hero_badge_three', 'Prayer support'),
('home_intro_title', 'A place that speaks clearly and receives people kindly'),
('home_intro_text', 'The Christ Walk was built for people who need truth without noise, warmth without confusion, and a place that feels ready to walk with them one step at a time.'),
('home_card_one_title', 'Bible answers that make sense'),
('home_card_one_text', 'Questions matter. We answer them carefully so people can leave with more light than when they came.'),
('home_card_two_title', 'Devotionals for real days'),
('home_card_two_text', 'Some days need encouragement. Some need correction. Some simply need a steady reminder that God is near.'),
('home_card_three_title', 'A place to be prayed for'),
('home_card_three_text', 'Prayer requests, testimonies, and thoughtful follow up help this site feel like ministry and not only a page on the internet.'),
('home_feature_title', 'Start with what you need today'),
('home_feature_text', 'You do not have to read everything at once. Begin with the part that meets you where you are.'),
('about_text', 'The Christ Walk exists to help people know Jesus Christ, trust the Word of God, grow in prayer, and live with a faith that is sincere, steady, and practical.'),
('mission_text', 'We want to share the love of Christ in a way that is biblical, welcoming, and useful for everyday life.'),
('footer_note', 'A warm place for Bible answers, prayer, devotionals, and honest encouragement.'),
('social_facebook', 'https://facebook.com/'),
('social_youtube', 'https://youtube.com/'),
('social_instagram', 'https://instagram.com/'),
('social_tiktok', 'https://tiktok.com/'),
('contact_email', 'official@christwalk.blog'),
('notification_email', 'official@christwalk.blog'),
('contact_phone', '+233 24 663 5752'),
('subscribe_title', 'Stay connected'),
('subscribe_text', 'Receive devotionals, Bible answers, and ministry updates by email.'),
('cta_title', 'Need prayer or looking for an answer'),
('cta_text', 'You can send a prayer request, ask a Bible question, or simply keep reading at your own pace.'),
('teens_hero_title', 'A place for teens and children to grow with joy, truth, and confidence in God.'),
('teens_hero_text', 'This page is for younger hearts and the families who care for them. It brings simple teaching, gentle encouragement, and words that are easier to carry into school, friendships, prayer, and daily life.'),
('teens_intro_title', 'Faith should feel close enough to live'),
('teens_intro_text', 'Young people do not only need rules. They need truth, examples, prayer, and words that help them see that God cares about their fears, choices, friendships, identity, and future.'),
('teens_note_title', 'What you will find here'),
('teens_note_text', 'Short readings, Bible help, and encouragement for teens, children, and families walking with them.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO answers (title, slug, category, excerpt, body, status, featured) VALUES
('What is salvation and how do I receive it?', 'what-is-salvation-and-how-do-i-receive-it', 'Salvation', 'A simple answer about grace, faith, repentance, and what it means to come to Christ.', 'Salvation is the work of God in Christ, not the reward for finally becoming good enough. Jesus gave His life for our sins and rose again so that we could be forgiven and brought into new life with God.\n\nA person receives salvation by turning to Christ in faith. That means trusting Him as Savior and Lord. Repentance is part of that turning. It is a real change of heart that moves away from sin and toward God.\n\nIf you are asking where to begin, begin honestly. Tell God the truth. Believe the gospel. Call on the name of the Lord. Then keep walking with Him through Scripture, prayer, and fellowship with other believers.', 'published', 1),
('How do I grow in prayer when my mind is busy?', 'how-do-i-grow-in-prayer-when-my-mind-is-busy', 'Prayer', 'Prayer does not begin with a perfect mind. It begins with a willing heart that keeps returning to God.', 'Many believers feel discouraged because their minds wander in prayer. But prayer is not only measured by how still your thoughts are. It is also shaped by whether you keep coming back to God instead of giving up.\n\nStart simply. Speak to God honestly. Open the Bible and pray through a verse. Keep a short list if that helps. Pray in the morning, during the day, and before sleep. Over time, prayer becomes less forced and more natural.\n\nDo not wait to feel especially spiritual before you pray. Pray because God is near and because He welcomes you.', 'published', 1),
('What should I do when fear keeps rising?', 'what-should-i-do-when-fear-keeps-rising', 'Faith', 'Fear can be loud, but it does not have to become the final voice in your life.', 'Fear often rises in waves. Sometimes it is tied to the future. Sometimes it comes after disappointment or pressure. Scripture does not pretend fear is small. It teaches us to bring it before God.\n\nWhen fear rises, return to what is true. God is faithful. God is present. God is not surprised by what troubles you. Speak His promises. Pray honestly. Stay near the Word. Reach out to trusted believers when needed.\n\nFaith is not the absence of pressure. Faith is the decision to keep leaning on God even while pressure is still present.', 'published', 1),
('How should a Christian live each day?', 'how-should-a-christian-live-each-day', 'Christian Living', 'The Christian life is not built only on big moments. It is shaped by daily obedience.', 'A Christian lives each day by staying close to Christ in ordinary ways. Read the Word. Pray. Walk in honesty. Turn away from sin. Love people well. Forgive quickly. Keep your heart soft before God.\n\nGrowth is often steady rather than dramatic. The Lord forms us through repeated obedience. Small choices matter. The way you speak matters. The way you handle disappointment matters. The way you respond when no one is watching matters.\n\nWhen you fall short, do not run away from God. Return quickly. There is mercy for the one who comes back to Him.', 'published', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO devotionals (title, slug, category, excerpt, body, cover_image, reading_time, status, featured, published_at) VALUES
('God still meets people in quiet places', 'god-still-meets-people-in-quiet-places', 'Devotional', 'Not every important moment with God happens in noise. Many happen in quiet faithfulness.', 'There are seasons when life feels loud and crowded. In those times people sometimes think they need a dramatic moment to feel close to God again. But often the Lord meets us in slower places. He meets us in Scripture opened at a kitchen table. He meets us in small prayers whispered before a new day begins. He meets us when we sit still long enough to remember that He is already near.\n\nDo not underestimate quiet faithfulness. The God who spoke through thunder also speaks peace to the heart that listens.', 'assets/images/devotional-default.png', '4 min read', 'published', 1, NOW()),
('When you feel behind, God is still at work', 'when-you-feel-behind-god-is-still-at-work', 'Encouragement', 'Feeling late is common. It does not mean God has misplaced your life.', 'Many people carry a quiet pressure about where they thought they would be by now. But God is not anxious about your timeline. He is not scrambling to repair what you think is delayed. He is wise, patient, and able to work deeply in ways you may not yet see.\n\nYou can be faithful where you are today while trusting Him with what comes next.', 'assets/images/devotional-two.png', '5 min read', 'published', 1, NOW()),
('You do not have to hide your weariness from God', 'you-do-not-have-to-hide-your-weariness-from-god', 'Prayer', 'God does not turn away from tired people who come honestly.', 'Some people think prayer must sound polished to be acceptable. But the Lord receives honest prayer. If you are tired, say so. If you are struggling, say so. If you do not have many words, bring the few you have.\n\nGod is not helped by pretending. He meets truth with grace. He gives strength to the weary and nearness to those who call on Him.', 'assets/images/devotional-three.png', '4 min read', 'published', 0, NOW())
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO youth_posts (title, slug, audience, excerpt, body, cover_image, reading_time, status, featured) VALUES
('You can follow God even when school feels heavy', 'you-can-follow-god-even-when-school-feels-heavy', 'Teens', 'Faith is not only for church days. God cares about pressure, deadlines, and the quiet things on your mind.', 'When school feels heavy, it is easy to think spiritual life has to wait until things calm down. But God meets people in the middle of real schedules. He cares about your stress, your choices, your friendships, and the way pressure touches your heart.\n\nTake a breath. Pray honestly. Ask the Lord for wisdom, peace, and strength to do what is in front of you today. Faith grows in real life, not outside of it.', 'assets/images/teens-page.png', '4 min read', 'published', 1),
('God sees children and delights in their trust', 'god-sees-children-and-delights-in-their-trust', 'Children', 'Children matter deeply to God, and the simple trust of a child is precious in His sight.', 'God does not overlook children. Jesus welcomed them. He cared for them. He spoke about their value with tenderness and honor.\n\nChildren can pray. Children can learn Scripture. Children can love Jesus with sincere hearts. Never treat a child as too small for God to notice.', 'assets/images/children-page.png', '3 min read', 'published', 1),
('Helping young hearts grow without fear', 'helping-young-hearts-grow-without-fear', 'Family', 'Families and teachers need words that guide with love and truth.', 'Young people grow best when truth is joined with patience. They need guidance, correction, safety, and prayer. They also need adults who listen well and point them to Christ with consistency.\n\nA home or ministry space becomes stronger when children and teens feel safe enough to ask, learn, and grow.', 'assets/images/teens-page.png', '4 min read', 'published', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);


INSERT INTO answers (title, slug, category, excerpt, body, status, featured) VALUES
('How do I return to God after drifting?', 'how-do-i-return-to-god-after-drifting', 'New Believers', 'Returning to God begins with honesty, not performance.', '<p>Sometimes people drift quietly. Prayer becomes thin. Scripture feels far away. The heart grows tired. Yet the way back to God is not hidden.</p><p>Return honestly. Tell the Lord where you have been and how your heart feels. Come back to Scripture. Pray again, even if the prayer is simple. Meet with believers who will point you toward Christ and not toward shame.</p><p>God is not calling you to pretend you were never weak. He is calling you to come home and keep walking with Him again.</p>', 'published', 0),
('What does it mean to trust God in uncertainty?', 'what-does-it-mean-to-trust-god-in-uncertainty', 'Faith', 'Trusting God does not mean understanding every detail before taking the next step.', '<p>Uncertainty can make a person feel stuck between fear and faith. Trusting God in that place means giving Him the weight of what you cannot control while still obeying what you already know.</p><p>You may not know how everything will unfold, but you can pray, stay truthful, keep your heart soft, and take the next right step. God often leads people a little at a time.</p><p>Faith is not always loud. Sometimes it looks like a quiet obedience that refuses to let fear become the final guide.</p>', 'published', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO devotionals (title, slug, category, excerpt, body, cover_image, reading_time, status, featured, published_at) VALUES
('Grace is still at work in slow seasons', 'grace-is-still-at-work-in-slow-seasons', 'Encouragement', 'A slow season is not proof that God has stepped away.', '<p>Some seasons move more slowly than we expected. Prayers take time. Growth feels hidden. The heart wonders whether anything is happening at all. Yet grace is often doing deep work in slow places.</p><p>The Lord does not waste hidden seasons. He teaches patience, softens motives, steadies faith, and strengthens roots where no one else can see.</p><p>If life feels slower than you hoped, do not despise the season. Keep walking with God. There is fruit that grows quietly before it becomes visible.</p>', 'assets/images/devotional-default.png', '4 min read', 'published', 0, NOW()),
('Christ is near in ordinary days', 'christ-is-near-in-ordinary-days', 'Devotional', 'The nearness of Christ is not reserved for dramatic moments.', '<p>Many days feel ordinary. There may be no special event, no striking answer, and no visible breakthrough. Yet Christ remains near in ordinary days.</p><p>He is near when you open Scripture before work. He is near when you whisper a prayer while carrying a burden. He is near when you choose patience, truth, and kindness in unnoticed moments.</p><p>Do not measure God only by dramatic experiences. His presence is often known in steady companionship.</p>', 'assets/images/devotional-two.png', '3 min read', 'published', 0, NOW())
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO youth_posts (title, slug, audience, excerpt, body, cover_image, reading_time, status, featured) VALUES
('You do not have to become someone else to be loved by God', 'you-do-not-have-to-become-someone-else-to-be-loved-by-god', 'Teens', 'Young people carry pressure to fit in, but God meets them with truth and real love.', '<p>There is a lot of pressure to be impressive, accepted, or always ahead. That pressure can make a young person feel as though they have to become someone else before they can rest.</p><p>God does not begin with pressure. He begins with truth. He sees you fully and still invites you near. In Christ, your worth is not built on trends, applause, or comparison.</p><p>Walk with God honestly. Let Him shape your heart without forcing yourself into an image that was never meant to carry your identity.</p>', 'assets/images/teens-page.png', '4 min read', 'published', 0),
('Jesus listens when children pray', 'jesus-listens-when-children-pray', 'Children', 'Children can speak to Jesus with simple faith and be heard.', '<p>Prayer does not have to be long or difficult. A child can talk to Jesus in simple words and be heard with love.</p><p>Children can thank Him, ask Him for help, tell Him when they feel afraid, and trust that He cares. Jesus is kind, and He listens to the prayers of little hearts.</p><p>This is one reason children should be taught to pray early and gently. God is already ready to hear them.</p>', 'assets/images/children-page.png', '3 min read', 'published', 0),
('Helping teens stay close to truth in a loud world', 'helping-teens-stay-close-to-truth-in-a-loud-world', 'Family', 'Families need courage and patience when guiding young people through confusing times.', '<p>The world can be loud and confusing for young people. Families and leaders need more than quick advice. They need wisdom, consistency, prayer, and a calm example.</p><p>Teens listen not only to words but also to tone, patience, and honesty. Keep truth clear, but keep your presence steady as well.</p><p>Young hearts often grow best where truth and warmth are both present.</p>', 'assets/images/teens-page.png', '4 min read', 'published', 0)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO testimony_submissions (name, email, message, requested_public, is_public) VALUES
('Ama', 'ama@example.com', 'The Lord met me in a very tired season and gave me peace again through simple prayer and His Word.', 1, 1),
('Kojo', 'kojo@example.com', 'I came looking for one answer and ended up feeling drawn back to prayer. I thank God for gentle help.', 1, 1);

INSERT INTO subscribers (name, email, topics, frequency, token, is_active, confirmed_at) VALUES
('Welcome Reader', 'welcome@example.com', 'answers,devotionals,youth,resources', 'immediate', 'welcome-example-token', 1, NOW()),
('Reader', 'reader@example.com', 'answers,devotionals', 'weekly', 'reader-example-token', 1, NOW())
ON DUPLICATE KEY UPDATE email = VALUES(email);

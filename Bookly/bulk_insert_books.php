<?php

include 'config.php';

$categories = [
    'Spirituality' => ['The Prophet', 'Bhagavad Gita', 'Siddhartha', 'A New Earth', 'The Alchemist', 'The Soul of Money', 'Zen and the Art of Motorcycle Maintenance', 'The Power of Now', 'Man\'s Search for Meaning', 'The Art of Happiness', 'Meditations', 'The Four Agreements', 'Tuesdays with Morrie', 'Eat Pray Love', 'The Road Less Traveled'],
    'Literacy' => ['Wuthering Heights', 'Pride and Prejudice', 'Great Expectations', 'Jane Eyre', 'The Great Gatsby', 'To Kill a Mockingbird', 'The Catcher in the Rye', '1984', 'Animal Farm', 'Brave New World', 'Fahrenheit 451', 'The Book Thief', 'Life of Pi', 'The Kite Runner', 'A Thousand Splendid Suns'],
    'Political' => ['The Prince', 'The Republic', 'Common Sense', 'The Communist Manifesto', 'State and Revolution', 'Anarchy State and Utopia', 'The Clash of Civilizations', 'The End of History', 'Why Nations Fail', 'The Road to Serfdom', 'On Liberty', 'The Origins of Totalitarianism', 'Inside the Third Reich', 'The Gulag Archipelago', 'Dark Money'],
    'Money Management' => ['Rich Dad Poor Dad', 'The Intelligent Investor', 'Think and Grow Rich', 'The Total Money Makeover', 'Your Money or Your Life', 'The Richest Man in Babylon', 'I Will Teach You to Be Rich', 'Millionaire Fastlane', 'The Psychology of Money', 'A Random Walk Down Wall Street', 'Common Stocks and Uncommon Profits', 'Bogleheads Guide to Investing', 'The Simple Path to Wealth', 'One Up On Wall Street', 'Quit Like a Millionaire'],
    'Comic' => ['Watchmen', 'The Sandman', 'Maus', 'Persepolis', 'Batman Year One', 'V for Vendetta', 'The Walking Dead', 'Saga', 'Kingdom Come', 'The Killing Joke', 'Bone', 'A Contract with God', 'Fun Home', 'Y The Last Man', 'Sin City'],
    'Science' => ['A Brief History of Time', 'The Selfish Gene', 'Cosmos', 'The Elegant Universe', 'Sapiens', 'The Gene', 'Astrophysics for People in a Hurry', 'The Emperor of All Maladies', 'Brief Answers to the Big Questions', 'The Body', 'The Man Who Mistook His Wife for a Hat', 'Chaos', 'The Double Helix', 'Silent Spring', 'Guns Germs and Steel'],
    'History' => ['The History of the Ancient World', '1776', 'Guns of August', 'A People\'s History of the United States', 'Collapse', 'Postwar', 'The Rise and Fall of the Third Reich', 'SPQR', 'Team of Rivals', 'The Silk Roads', 'Battle Cry of Freedom', 'The Wright Brothers', 'D-Day', 'Alexander Hamilton', 'Genghis Khan and the Making of the Modern World'],
    'Mystery' => ['The Girl with the Dragon Tattoo', 'Gone Girl', 'The Big Sleep', 'The Adventures of Sherlock Holmes', 'And Then There Were None', 'In the Woods', 'The Da Vinci Code', 'Murder on the Orient Express', 'The Maltese Falcon', 'The Shadow of the Wind', 'Postmortem', 'The Alienist', 'Defending Jacob', 'The Silent Patient', 'Big Little Lies'],
    'Biography' => ['Steve Jobs', 'The Diary of a Young Girl', 'Long Walk to Freedom', 'The Autobiography of Malcolm X', 'I Know Why the Caged Bird Sings', 'Becoming', 'Unbroken', 'Educated', 'Open', 'The Glass Castle', 'Wait Till Next Year', 'Shoe Dog', 'Grant', 'Leonardo da Vinci', 'Titan'],
    'Fiction' => ['The Alchemist', 'One Hundred Years of Solitude', 'The Shadow of the Wind', 'The Night Circus', 'American Gods', 'Circe', 'The Seven Husbands of Evelyn Hugo', 'Daisy Jones & The Six', 'Ready Player One', 'The Martian', 'Station Eleven', 'Where the Crawdads Sing', 'Small Great Things', 'Little Fires Everywhere', 'The Silent Patient']
];

$images = [
    "a suitable boy.jpg", "an equal music.jpg", "an era of darkness.jpg", "bhagavad gita.jpg", "from heaven lake.jpg",
    "half girlfriend.webp", "india positive.jpg", "inglorious empire.jpg", "kai po che.jpg", "malgudi days.jpg",
    "my days a memoir.jpg", "prime minister.jpg", "revolution twenty20.jpg", "scion of lkshvaku.jpg", "sita.jpg",
    "suheldev.jpg", "swami and friends.jpg", "the 3 mistakes of my life.jpg", "the alchemist.jpg", "the english teacher.jpg",
    "the great indian novel.jpg", "the lowland.jpeg", "the namesake.jpg", "unaccustomed earth.jpg", "wings of fire.webp"
];

$img_count = count($images);
$inserted = 0;

foreach ($categories as $genre => $titles) {
    foreach ($titles as $index => $title) {
        $price = rand(199, 999);
        $image = $images[rand(0, $img_count - 1)];
        $safe_title = mysqli_real_escape_string($conn, $title);
        
        $insert = mysqli_query($conn, "INSERT INTO `products`(name, price, category, image) VALUES('$safe_title', '$price', '$genre', '$image')") or die('insert failed for '.$title);
        if($insert) $inserted++;
    }
}

echo "<h1>Success!</h1>";
echo "<p>Inserted $inserted books across 10 categories.</p>";
echo "<a href='admin_products.php' style='padding: 1rem 2rem; background: #8e44ad; color: #fff; text-decoration: none;'>Go to Admin Panel</a>";

?>

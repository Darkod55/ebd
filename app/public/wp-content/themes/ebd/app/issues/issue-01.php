<?php

/**
 * Issue 01 running order.
 *
 * Article spreads name a source (`from`) and a word budget.
 * Issue::hydrate() pours the manuscript in, whole paragraphs at a time,
 * and inserts extra two-column spreads when an ending would overflow.
 * placeholder: true means the picture or the words are standing in.
 */

return [
    'title' => 'Issue 01',
    'spreads' => [
        [
            'slug' => 'cover',
            'title' => 'A new chapter',
            'layout' => 'issue-opener',
            'placeholder' => true,
            'thumbnail' => 'Portrait_Cover_Green_Gown_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                'mark' => 'EBD',
                'cover' => [
                    'file' => 'Portrait_Cover_Green_Gown_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A woman in a dark green satin dress. Not the Issue 01 cover photograph.',
                    'issue' => 'Issue 01 · Dec 2026',
                    'chapter' => 'A new chapter',
                    'mark' => 'EBD',
                    'magazine' => 'Magazine',
                    'picks' => 'Style Picks for Christmas & beyond',
                    'headline' => 'Redefining what luxury means',
                    'line' => 'Beautiful Contradictions of life',
                ],
                'film' => [
                    'file' => 'Still_Opener_Film_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder still. A woman in a black blazer, smiling. Not the Issue 01 film.',
                    'play' => 'Play. The film is still to come.',
                ],
                'pillars' => [
                    ['n' => '01', 'title' => 'Our Legacy', 'text' => 'Founded in 2017 as an ethical fashion directory, with core values that will continue to shape our work.'],
                    ['n' => '02', 'title' => 'Our Past', 'text' => 'Nearly a decade of building, learning, and refining – now seeing sustainability through a more discerning lens.'],
                    ['n' => '03', 'title' => 'Our Future', 'text' => 'A new luxury editorial magazine, backed by a directory of brands – where aesthetics, ethics and sustainability are the standard.'],
                ],
            ],
        ],
        [
            'slug' => 'contents',
            'title' => 'Contents',
            'layout' => 'contents-index',
            'placeholder' => false,
        ],
        [
            'slug' => 'letter',
            'title' => 'Letter from the Editor',
            'layout' => 'letter-portrait',
            'placeholder' => true,
            'thumbnail' => 'Portrait_Placeholder_Woman_01_EBD_Magazine_2026.webp',
            'data' => [
                'kicker' => 'Letter',
                'heading' => 'Letter from the Editor',
                'stand' => 'An invitation to look again at what luxury is for.',
                'image' => 'Portrait_Placeholder_Woman_01_EBD_Magazine_2026.webp',
                'image_alt' => 'Placeholder portrait. Not a photograph of Roberta Lee.',
                'image_note' => 'Placeholder portrait',
                'sign' => 'Roberta Lee',
                'sign_role' => 'Editor-in-Chief',
                'flag' => 'Placeholder',
                'paragraphs' => [
                    'This letter is a placeholder, written so the first edition can be read in order. It is not Roberta Lee’s own copy, and it will be replaced when her note arrives. I am speaking in the first person only to give the issue a voice at the door. Welcome to Ethical Brand Directory.',
                    'For a year I have been asking the people who make beautiful things a plain question. What does luxury look like when it has to answer for itself? I do not mean a louder mark. I mean care, made visible in the cloth, in the workshop, and in the decision to leave a place better than we found it. That is the promise of this magazine: redefining what luxury looks like.',
                    'The features that follow take that question into five rooms. Thiemo Albers-Daly looks at Formula 1 beyond the glitz. Dr. Stacy Feiner writes about putting family values into practice. Ildiko Markus considers the freedom to choose. Viorela Coman, our beauty editor, offers Orveda as her pick. Priscilla Stephan closes the edition on making an extraordinary difference. Five different pieces of work, held to one standard.',
                    'Please read them slowly. The authors wrote their own words, and this letter is not a substitute for that. I am glad you are here for the first one.',
                ],
            ],
        ],
        [
            'slug' => 'beautiful-contradictions',
            'title' => 'Beautiful Contradictions',
            'layout' => 'fashion-feature',
            'placeholder' => true,
            'thumbnail' => 'Portrait_Fashion_Red_Gown_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap left and right for the real Beautiful Contradictions shoot when the files arrive.
                'heading' => 'Beautiful Contradictions',
                'byline' => 'Roberta Lee',
                'opening' => 'There\'s a point many women reach where nothing is obviously wrong with their wardrobe, and yet something doesn\'t feel right. You can still get dressed, you have clothes you like, and from the outside you may look perfectly put together, but there is a disconnect between how you feel, how',
                'continuation' => ' you hope to be met, and the woman you meant the clothes to speak for.',
                'more' => [
                    'Placeholder. The dress can be right and still feel like someone else’s decision. A vintage cut, taken apart and sewn again, puts that choice back in your hands.',
                    'The clothes you already own are not the problem. The problem is the morning they stop sounding like you.',
                ],
                'tall' => [
                    'Placeholder. A reclaimed dress does not ask you to become someone else. It asks the garment to meet the person who is already there.',
                    'A mirror can agree with a stranger and still argue with you.',
                ],
                'quote' => 'This is a pull quote a repeated line from the story it goes here',
                'caption' => 'Brands featured: The vintage dress reimagined by The Reclaimery.',
                'credits' => [
                    ['role' => 'Photography', 'names' => 'Natalia Ruszczuk'],
                    ['role' => 'Creative direction', 'names' => 'Roberta Lee'],
                    ['role' => 'Styling', 'names' => 'Roberta Lee'],
                    ['role' => 'Hair & make-up', 'names' => 'Viorela Coman'],
                    ['role' => 'Models', 'names' => 'Beth M, Savannah P, Emma T, Rae B, Elainea E'],
                    ['role' => 'Modelling agency', 'names' => 'Zebedee Talent'],
                ],
                'left' => [
                    'file' => 'Portrait_Fashion_Sequin_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A model in a sequinned evening dress against a plain grey studio wall. Not the Beautiful Contradictions shoot.',
                    'position' => 'center 12%',
                ],
                'right' => [
                    'file' => 'Portrait_Fashion_Red_Gown_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A model in a full-length red gown on a plain grey studio backdrop. Not the Beautiful Contradictions shoot.',
                    'position' => '62% 42%',
                ],
            ],
        ],
        [
            'slug' => 'beautiful-contradictions-continued',
            'title' => 'Beautiful Contradictions',
            'layout' => 'fashion-essay',
            'placeholder' => true,
            'thumbnail' => 'Portrait_Fashion_Group_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap group and portrait for the real shoot when the files arrive.
                'heading' => 'Beautiful Contradictions',
                'paragraphs' => [
                    'There\'s a point many women reach where nothing is obviously wrong with their wardrobe, and yet something doesn\'t feel right. You can still get dressed, you have clothes you like, and from the outside you may look perfectly put together, but there is a disconnect between how you feel, how you want to show up and what your clothes are actually communicating.',
                    'This is what I describe as the style identity gap: the space between the way you see yourself, the way you want to be perceived and the clothes you actually wear. It isn\'t simply about whether something suits you. Our clothes are part of how we present ourselves to other people, but they also have a relationship with how we experience ourselves, which is why the psychology of clothing, identity and self-perception is relevant to the work I do as a stylist, image consultant and coach.',
                    'The gap can develop for all sorts of reasons. Your career may have changed, your responsibilities may have increased, your body may have changed, your understanding of yourself may have evolved, or you may have spent years buying beautiful clothes for the life you imagined you would have while your actual life turned',
                ],
                'continuation' => ' out differently from the life you had planned.',
                'tall' => [
                    'Placeholder. The wardrobe can catch up. It does not have to be thrown away to do it. The gap closes when the clothes start describing the life you are actually living, not the one the rail was bought for.',
                ],
                'quote' => 'The space between the way you see yourself and the clothes you actually wear.',
                'caption' => 'Brands featured: placeholder.',
                'group' => [
                    'file' => 'Portrait_Fashion_Group_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. Three women of different ages in dresses against a grey studio wall. Not the Beautiful Contradictions shoot.',
                    'position' => 'center 20%',
                ],
                'portrait' => [
                    'file' => 'Portrait_Fashion_Braids_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A woman with long braids in a coral-red top, looking over her shoulder. Not the Beautiful Contradictions shoot.',
                    'position' => 'center 18%',
                ],
            ],
        ],
        [
            'slug' => 'beautiful-contradictions-portrait',
            'title' => 'Beautiful Contradictions',
            'layout' => 'fashion-pair',
            'placeholder' => true,
            'thumbnail' => 'Portrait_Fashion_Satin_Gown_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap the portrait and the group for the real shoot when the files arrive.
                'heading' => 'Beautiful Contradictions',
                'line' => 'How you feel, how you want to show up and what your clothes are actually communicating.',
                'columns' => [
                    [
                        'Placeholder. A wardrobe collects a life, and then the life moves. The jacket that announced a new job can keep announcing it long after the work has changed shape. The dress bought for evenings you no longer keep still takes the rail, and every morning it asks to be explained.',
                        'I see this when a woman stands in front of her own clothes and cannot find one thing that sounds like the week she is actually having. The pieces are not failures. They are answers to questions she has stopped asking.',
                    ],
                    [
                        'Placeholder. Dressing for the life you have is quieter than dressing for the life you planned. It means looking at the hours, the rooms and the body you bring into them, and letting the clothes agree. Nothing has to be thrown out to begin.',
                        'A hem, a cloth you stopped reaching for, a colour that no longer belongs to the day: small edits can close the gap. What you put on should be able to say, without a speech, who you are on an ordinary Tuesday. That is the only standard I hold the clothes to. The garment has to meet you there.',
                    ],
                ],
                'portrait' => [
                    'file' => 'Portrait_Fashion_Satin_Gown_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A woman in a full-length purple satin gown on a dark grey studio backdrop. Not the Beautiful Contradictions shoot.',
                    'position' => 'center 18%',
                ],
                'group' => [
                    'file' => 'Portrait_Fashion_Trio_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. Three women in bright dresses in a studio. Not the Beautiful Contradictions shoot.',
                    'position' => 'center 16%',
                ],
            ],
        ],
        [
            'slug' => 'party-edit',
            'title' => 'Party Edit',
            'layout' => 'party-edit',
            'placeholder' => true,
            'thumbnail' => 'Still_Party_Dress_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap each file for the real Party Edit and Men’s Picks products when they arrive.
                'heading' => 'Party Edit',
                'kicker' => 'Party Edit',
                'men' => 'Men’s Picks',
                'credits' => '1. Dress by XX  2. Earrings by XX  3. Bag by Aranyani  4. Shoes by XXX  5. Refillable candle by XXXX',
                'items' => [
                    [
                        'slot' => 'dress',
                        'n' => '1.',
                        'file' => 'Still_Party_Dress_Placeholder_EBD_Magazine_2026.webp',
                        'alt' => 'Placeholder. A woman in a burgundy evening dress. Not the Party Edit dress.',
                    ],
                    [
                        'slot' => 'ear',
                        'n' => '2.',
                        'file' => 'Still_Party_Earrings_Placeholder_EBD_Magazine_2026.webp',
                        'alt' => 'Placeholder. A pair of pearl drop earrings. Not the Party Edit earrings.',
                    ],
                    [
                        'slot' => 'bag',
                        'n' => '3.',
                        'file' => 'Still_Party_Bag_Placeholder_EBD_Magazine_2026.webp',
                        'alt' => 'Placeholder. A black handbag with gold hardware. Not the Aranyani bag.',
                    ],
                    [
                        'slot' => 'shoe',
                        'n' => '4.',
                        'file' => 'Still_Party_Shoe_Placeholder_EBD_Magazine_2026.webp',
                        'alt' => 'Placeholder. A pair of red pointed heels. Not the Party Edit shoes.',
                    ],
                    [
                        'slot' => 'candle',
                        'n' => '5.',
                        'file' => 'Still_Party_Candle_Placeholder_EBD_Magazine_2026.webp',
                        'alt' => 'Placeholder. A gold candle. Not the refillable candle in the edit.',
                    ],
                ],
                'shirt' => [
                    'n' => '1.',
                    'file' => 'Still_Party_Shirt_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A dark floral shirt. Not a Men’s Picks product.',
                ],
            ],
        ],
        [
            'slug' => 'colour-edit',
            'title' => 'Colour Edit',
            'layout' => 'colour-edit',
            'placeholder' => true,
            'thumbnail' => 'Colour_Edit_Aqua_Plate_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap each cutout for the real Colour Edit products when the files arrive.
                'heading' => 'Colour Edit',
                'plate' => 'Colour_Edit_Aqua_Plate_Placeholder_EBD_Magazine_2026.webp',
                'plate_alt' => 'Placeholder. An aqua collage with the line Aqua Splash, Pantone Colour of 2027. Not a finished colour story.',
                'credits' => '1. Case by XX  2. Tie by XX  3. Carafe by XX  4. Shoes by XX  5. Brush by XX  6. Scarf by XX  7. Polish by XX',
                'items' => [
                    ['slot' => 'case', 'n' => '1.', 'file' => 'Colour_Edit_Case_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. An open green case of counters. Not a finished Colour Edit product.'],
                    ['slot' => 'tie', 'n' => '2.', 'file' => 'Colour_Edit_Tie_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A teal necktie. Not a finished Colour Edit product.'],
                    ['slot' => 'carafe', 'n' => '3.', 'file' => 'Colour_Edit_Carafe_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A turquoise glass carafe. Not a finished Colour Edit product.'],
                    ['slot' => 'shoe', 'n' => '4.', 'file' => 'Colour_Edit_Shoe_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A turquoise platform sandal. Not a finished Colour Edit product.'],
                    ['slot' => 'brush', 'n' => '5.', 'file' => 'Colour_Edit_Brush_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A pale green toothbrush and case. Not a finished Colour Edit product.'],
                    ['slot' => 'scarf', 'n' => '6.', 'file' => 'Colour_Edit_Scarf_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A floral scarf in blue and green. Not a finished Colour Edit product.'],
                    ['slot' => 'polish', 'n' => '7.', 'file' => 'Colour_Edit_Polish_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Placeholder. A bottle of turquoise nail polish. Not a finished Colour Edit product.'],
                ],
            ],
        ],
        [
            'slug' => 'style-identity-gap',
            'title' => 'Style Identity Gap',
            'layout' => 'identity-gap',
            'placeholder' => true,
            'thumbnail' => 'Ad_Simon_Lloyd_Fish_Jacket_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                // Swap the jacket for the real Simon Lloyd Fish advertisement when the file arrives.
                'heading' => 'Style Identity Gap: What It Is, Why It<br>Happens and How to Close It',
                'columns' => [
                    [
                        ['text' => 'There\'s a point many women reach where nothing is obviously wrong with their wardrobe, and yet something doesn\'t feel right. You can still get dressed, you have clothes you like, and from the outside you may look perfectly put together, but there is a disconnect between how you feel, how you want to show up and what your clothes are actually communicating.'],
                        ['text' => 'This is what I describe as the style identity gap: the space between the way you see yourself, the way you want to be perceived and the clothes you actually wear. It isn\'t simply about whether something suits you. Our clothes are part of how we present ourselves to other people, but they also have a relationship with how we experience ourselves, which is why the psychology of clothing, identity and self-perception is relevant to the work I do as a stylist, image consultant and coach. The gap can develop for all sorts of reasons. Your career may have changed, your responsibilities may have increased, your body may have changed.'],
                    ],
                    [
                        ['text' => 'Your understanding of yourself may have evolved, or you may have spent years buying beautiful clothes for the life you imagined you would have while your actual life turned out rather differently. The result can be a wardrobe that looks perfectly acceptable on paper, but doesn\'t feel particularly connected to the woman wearing it.'],
                        ['text' => 'Placeholder. Closing it is quieter than replacing a wardrobe. I start with the life that is actually being lived: the hours, the rooms, and the way a woman wants to be met when she walks into them. A dress can be right and still answer a question she stopped asking. Nothing has to be thrown away on the first morning. A hem, a cloth she stopped reaching for, a colour that belonged to a life on paper: small edits can bring the rail back into agreement. What she puts on should be able to say, without a speech, who she is on an ordinary Tuesday. The garment should be able to meet her there. A mirror can agree with the woman on paper and still argue with the woman in the room.', 'placeholder' => true],
                    ],
                ],
                'ad' => [
                    'file' => 'Ad_Simon_Lloyd_Fish_Jacket_Placeholder_EBD_Magazine_2026.webp',
                    'alt' => 'Placeholder. A purple velvet jacket on a dress form in a shop. Not a Simon Lloyd Fish garment.',
                    'brand' => 'SIMON LLOYD FISH',
                    'where' => 'BERKELEY SQUARE — MAYFAIR — LONDON',
                    'qr' => 'Ad_Simon_Lloyd_Fish_QR_Placeholder_EBD_Magazine_2026.webp',
                    'qr_alt' => 'Placeholder QR code. It encodes the words Simon Lloyd Fish placeholder.',
                ],
            ],
        ],
        [
            'slug' => 'formula-1',
            'from' => 'formula-1',
            'layout' => 'article-cover',
            'words' => 0,
            'placeholder' => true,
            'thumbnail' => 'Formula_1_Grand_Prix_Race_EBD_Magazine_2026.webp',
            'data' => [
                'image' => 'Formula_1_Grand_Prix_Race_EBD_Magazine_2026.webp',
                'image_alt' => 'Formula 1 cars racing at night beneath a large Heineken 0.0 sign.',
                'note' => 'Placeholder photograph. Heineken, FIA and F1 marks. Rights unconfirmed.',
            ],
        ],
        [
            'slug' => 'formula-1-grid',
            'from' => 'formula-1',
            'layout' => 'article-three-column-images',
            'text_cols' => 1,
            'words' => 281,
            'placeholder' => true,
            'data' => [
                'flow' => [100, 45, 42, 67],
                'figures' => [
                    ['slot' => 'top', 'file' => 'Formula_1_Grand_Prix_Race_EBD_Magazine_2026.webp', 'alt' => 'Formula 1 cars racing at night.', 'caption' => 'Placeholder. Heineken, FIA and F1 marks are in the frame. Rights unconfirmed.', 'position' => 'center 100%'],
                    ['slot' => 'mid', 'file' => 'Still_Night_Wheel_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'A hand on a steering wheel at dusk.', 'caption' => 'Placeholder photograph. Unsplash.'],
                    ['slot' => 'end', 'file' => 'Still_Workshop_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'A machinist at a lathe.', 'caption' => 'Placeholder photograph. Unsplash.'],
                ],
            ],
        ],
        [
            'slug' => 'formula-1-feature',
            'from' => 'formula-1',
            'layout' => 'article-feature',
            'text_cols' => 1,
            'words' => 203,
            'placeholder' => true,
            'data' => [
                'flow' => [100, 103],
                'tall' => [
                    [
                        'Placeholder. The grandstand and the film now sell the same Sunday.',
                        'One ticket is still dear. The other is a subscription.',
                    ],
                    [
                        'The paddock pass was the old luxury. A season of films is the new one, and they are not the same purchase.',
                    ],
                ],
                'notes' => [
                    [],
                    [
                        'Placeholder. Books, paddock radio and a race-weekend feed now carry the weekend to people who will never hold a ticket.',
                        'A paddock pass is still rare. A season of films is not.',
                        'Hospitality and a film deal are two prices for one race.',
                        'One of those rooms is cheap. The other is still a luxury.',
                    ],
                ],
                'figure' => ['file' => 'Still_Circuit_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'An empty circuit curving past a grandstand.', 'caption' => 'Placeholder photograph. Pexels.', 'position' => 'center 60%'],
                'stats' => [
                    ['kicker' => 'Twenty-two', 'line' => 'Drivers on the grid'],
                    ['kicker' => 'Since 1950', 'line' => 'The pinnacle of motorsport'],
                    ['kicker' => 'Seventy-six', 'line' => 'Years on the calendar'],
                    ['kicker' => 'Sell-out', 'line' => 'A full grandstand'],
                ],
            ],
        ],
        [
            'slug' => 'formula-1-photos',
            'from' => 'formula-1',
            'layout' => 'article-photo-grid',
            'text_cols' => 1,
            'words' => 150,
            'placeholder' => true,
            'data' => [
                'tall' => [
                    'Placeholder. What the series sold was not a cheaper ticket. It was a way to stand in the crowd without leaving the room.',
                    'The grandstand is still the luxury. The film is how everyone else arrives at the same weekend.',
                ],
                'aside' => [
                    'kicker' => 'Placeholder · The Drive to Survive effect',
                    'lines' => [
                        'A placeholder sidebar. Grandstands, hospitality and the ticket have become part of the luxury, not a sideshow to the racing.',
                        'A seat with a name on it is now sold the way a suite is sold.',
                        'The crowd in the film and the crowd on the fence are no longer the same people.',
                    ],
                ],
                'band' => [
                    ['kicker' => 'Sell-out', 'line' => 'Grandstands as a luxury product'],
                    ['kicker' => 'At home', 'line' => 'A new audience, same weekend'],
                    ['kicker' => 'The ticket', 'line' => 'Dear, and still the point'],
                ],
                'figures' => [
                    ['slot' => 'a', 'file' => 'Still_Skyline_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'A city skyline at dusk.', 'caption' => 'Placeholder. Unsplash.'],
                    ['slot' => 'b', 'file' => 'Still_Hospitality_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'A drink being poured.', 'caption' => 'Placeholder. Unsplash.'],
                    ['slot' => 'd', 'file' => 'Still_Desert_Road_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'An open road.', 'caption' => 'Placeholder. Unsplash.'],
                    ['slot' => 'e', 'file' => 'Still_Interior_Detail_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'An interior detail.', 'caption' => 'Placeholder. Unsplash.'],
                ],
            ],
        ],
        [
            'slug' => 'formula-1-numbers',
            'from' => 'formula-1',
            'layout' => 'article-pair',
            'text_cols' => 1,
            'words' => 301,
            'placeholder' => true,
            'data' => [
                'flow' => [146, 160],
                'figure' => ['file' => 'Still_Workshop_Placeholder_EBD_Magazine_2026.webp', 'alt' => 'Work at a lathe.', 'caption' => 'Placeholder photograph. Unsplash.', 'position' => 'center 30%'],
                'tall' => [
                    [
                        'Placeholder. A calendar that flies less is a quiet luxury: the same races, fewer miles, a smaller carbon bill, and the same trophy at the end of it.',
                    ],
                    [
                        'The garage door is more open than it was. The grid is not, and that difference is the whole argument.',
                    ],
                ],
                'notes' => [
                    [
                        'Placeholder. The 500 tonnes saved in one European run is one line in a longer account.',
                        'Calendar, freight, fuel, and the road car that inherits the experiment.',
                    ],
                    [
                        'Placeholder. Inclusion here is not a slogan beside the garage.',
                        'It is a seat that fits, a series that is watched, and a job that used to be offered to one kind of candidate.',
                    ],
                ],
                'band' => [
                    ['kicker' => '500 tonnes', 'line' => 'CO2e saved in one European run'],
                    ['kicker' => 'HVO100', 'line' => 'Biofuel in the trucks, 2024'],
                    ['kicker' => 'F1 Academy', 'line' => 'A junior series of its own'],
                ],
            ],
        ],
        [
            'slug' => 'formula-1-close',
            'from' => 'formula-1',
            'layout' => 'article-close',
            'text_cols' => 1,
            'words' => 182,
            'placeholder' => true,
            'data' => [
                'tall' => [
                    [
                        'Placeholder. Fashion did not replace the racing. It gave the weekend a second audience, and that audience bought a ticket of its own.',
                    ],
                    [
                        'Placeholder. A clothing line, a junior seat and a film deal now travel with the car. The scarce thing is still a place on the grid.',
                        'The rest of the weekend has learned how to be sold.',
                    ],
                ],
                'flow' => [90, 92],
                'figure' => ['file' => 'Portrait_Wide_Thiemo_Albers-Daly_Motorsport_Journalist_EBD_Magazine_2026.webp', 'alt' => 'Thiemo Albers-Daly.', 'caption' => 'Thiemo Albers-Daly. Photograph supplied with the manuscript.', 'position' => 'center 25%'],
                'qa' => [
                    ['q' => 'What changed for the fan?', 'a' => 'Placeholder. A weekend can now be followed from a sofa, a short film, or a grandstand with a driver’s name on it. The ticket is still dear. The story is not.'],
                    ['q' => 'And for the teams?', 'a' => 'Placeholder. Fashion, partners and a wider crowd are part of the grid’s public life. The racing is still the point. The audience around it is larger than it was.'],
                    ['q' => 'What stays scarce?', 'a' => 'Placeholder. A seat on the grid, and a pass for the garage. Everything written around those two has multiplied.'],
                ],
                'bio' => [
                    'name' => 'Thiemo Albers-Daly',
                    'photo' => 'Portrait_Thiemo_Albers-Daly_Motorsport_Journalist_EBD_Magazine_2026.webp',
                    'text' => 'Placeholder biography. Thiemo Albers-Daly is a freelance motorsport journalist and PR consultant. This note was written for the layout. It is not a supplied biography.',
                ],
            ],
        ],
        [
            'slug' => 'formula-1-ad',
            'from' => 'formula-1',
            'layout' => 'article-with-half-ad',
            'words' => 220,
            'ending' => true,
            'ad' => 'aurelle',
            'placeholder' => true,
            'data' => [
                'editorial' => true,
                'notes' => [
                    'Placeholder. The last luxury is not the suite. It is the choice: a sofa, a grandstand, a garage, or the grid itself.',
                    'Seventy-six years on, the ticket is dearer and the audience is wider, and neither fact has cancelled the other.',
                    'The suite, the sofa and the pit wall are three ways of watching, and the sport now needs all three.',
                    'What used to be one expensive afternoon is now a season you can enter at several prices.',
                ],
                'tall' => [
                    'Placeholder. The luxury that lasted is the one that could be entered from more than one door.',
                ],
            ],
        ],
        [
            'slug' => 'ad-halden',
            'title' => 'Placeholder ad · Halden & Co.',
            'layout' => 'ad-full-bleed',
            'ad' => 'halden',
            'placeholder' => true,
            'thumbnail' => 'Ad_Wine_Placeholder_EBD_Magazine_2026.webp',
        ],
        [
            'slug' => 'family-values',
            'from' => 'family-values',
            'layout' => 'article-opener-banner',
            'words' => 120,
            'placeholder' => true,
            'thumbnail' => 'Still_Table_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                'image' => 'Still_Table_Placeholder_EBD_Magazine_2026.webp',
                'image_alt' => 'Placeholder photograph of a laid table. Not from the article.',
            ],
        ],
        [
            'slug' => 'family-values-columns',
            'from' => 'family-values',
            'layout' => 'article-two-column',
            'words' => 320,
        ],
        [
            'slug' => 'family-values-ad',
            'from' => 'family-values',
            'layout' => 'article-with-half-ad',
            'words' => 140,
            'ending' => true,
            'ad' => 'sable',
            'placeholder' => true,
        ],
        [
            'slug' => 'ad-vesper',
            'title' => 'Placeholder ad · Vesper Atelier',
            'layout' => 'ad-poster',
            'ad' => 'vesper',
            'placeholder' => true,
            'thumbnail' => 'Ad_Fragrance_Placeholder_EBD_Magazine_2026.webp',
        ],
        [
            'slug' => 'extraordinary-difference',
            'from' => 'extraordinary-difference',
            'layout' => 'article-opener',
            'words' => 140,
            'placeholder' => true,
            'thumbnail' => 'Still_Street_Style_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                'image' => 'Still_Street_Style_Placeholder_EBD_Magazine_2026.webp',
                'image_alt' => 'Placeholder street photograph. Not of Priscilla Stephan.',
            ],
        ],
        [
            'slug' => 'extraordinary-difference-quote',
            'from' => 'extraordinary-difference',
            'layout' => 'pull-quote',
            'words' => 100,
        ],
        [
            'slug' => 'extraordinary-difference-end',
            'from' => 'extraordinary-difference',
            'layout' => 'article-two-column',
            'words' => 280,
            'ending' => true,
        ],
        [
            'slug' => 'ad-brancaster',
            'title' => 'Placeholder ad · Brancaster House',
            'layout' => 'ad-full-bleed',
            'ad' => 'brancaster',
            'placeholder' => true,
            'thumbnail' => 'Ad_Hotel_Placeholder_EBD_Magazine_2026.webp',
        ],
        [
            'slug' => 'freedom-to-choose',
            'from' => 'freedom-to-choose',
            'layout' => 'article-opener',
            'words' => 150,
            'placeholder' => true,
            'thumbnail' => 'Still_Interior_Detail_Placeholder_EBD_Magazine_2026.webp',
            'data' => [
                'image' => 'Still_Interior_Detail_Placeholder_EBD_Magazine_2026.webp',
                'image_alt' => 'Placeholder interior photograph.',
            ],
        ],
        [
            'slug' => 'freedom-to-choose-end',
            'from' => 'freedom-to-choose',
            'layout' => 'article-three-column',
            'words' => 280,
            'ending' => true,
        ],
        [
            'slug' => 'ad-sable-page',
            'title' => 'Placeholder ad · Sable Route',
            'layout' => 'ad-diagonal',
            'ad' => 'sable',
            'placeholder' => true,
            'thumbnail' => 'Ad_Coast_Placeholder_EBD_Magazine_2026.webp',
        ],
        [
            'slug' => 'orveda',
            'from' => 'orveda',
            'layout' => 'article-opener',
            'words' => 130,
            'thumbnail' => 'Packshot_Orveda_Omnipotent_Concentrate_EBD_Magazine_2026.webp',
            'data' => [
                'image' => 'Packshot_Orveda_Omnipotent_Concentrate_EBD_Magazine_2026.webp',
                'image_alt' => 'Orveda Omnipotent Concentrate bottle.',
            ],
        ],
        [
            'slug' => 'orveda-end',
            'from' => 'orveda',
            'layout' => 'article-two-column',
            'words' => 320,
            'ending' => true,
        ],
        [
            'slug' => 'ad-lumen',
            'title' => 'Placeholder ad · Lumen Press',
            'layout' => 'ad-poster',
            'ad' => 'lumen',
            'placeholder' => true,
            'thumbnail' => 'Ad_Interior_Placeholder_EBD_Magazine_2026.webp',
        ],
        [
            'slug' => 'the-edit',
            'title' => 'The Edit',
            'layout' => 'brand-grid',
            'placeholder' => true,
            'data' => [
                'heading' => 'The Edit',
                'dek' => 'Names as supplied. The photographs are placeholders, not the houses themselves.',
                'brands' => [
                    ['name' => 'The Reclaimery', 'image' => 'Still_Shop_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                    ['name' => 'Sylvia Piechulla', 'image' => 'Still_Flowers_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                    ['name' => 'Sanyukta Shtrestha', 'image' => 'Still_Desert_Road_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                    ['name' => 'Haus Dhalia', 'image' => 'Ad_Interior_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                    ['name' => 'Loft & Daughter', 'image' => 'Ad_Atelier_Cloth_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                    ['name' => 'Jia De Lara', 'image' => 'Still_Table_Placeholder_EBD_Magazine_2026.webp', 'placeholder' => true],
                ],
            ],
        ],
        [
            'slug' => 'contributors',
            'title' => 'Contributors',
            'layout' => 'contributors-grid',
            'placeholder' => true,
        ],
        [
            'slug' => 'masthead',
            'title' => 'Masthead',
            'layout' => 'colophon-page',
            'placeholder' => true,
            'data' => [
                'issue_line' => 'Issue 01 | Winter 2026',
                'groups' => [
                    ['label' => 'Editorial', 'lines' => [
                        'Editor-in-Chief — Roberta Lee',
                        'Editor and fact checker — Hermione',
                        'Beauty Editor — Viorela Coman',
                    ]],
                    ['label' => 'This issue', 'lines' => [
                        'Thiemo Albers-Daly',
                        'Dr. Stacy Feiner',
                        'Priscilla Stephan',
                        'Ildiko Markus',
                    ]],
                    ['label' => 'Publishing', 'lines' => [
                        'Ethical Brand Directory Magazine',
                        'Placeholder imprint. Address and company details to come.',
                        'Printed matter, set for the screen.',
                    ]],
                ],
            ],
        ],
        [
            'slug' => 'cover-framed',
            'title' => 'Layout study · framed cover',
            'layout' => 'cover-framed',
            'study' => true,
            'placeholder' => true,
            'data' => [
                'heading' => 'Show the Love',
                'dek' => 'A second cover treatment, for comparison.',
                'issue_line' => 'Issue 01 | Winter 2026',
                'image' => 'Cover_Fashion_Editorial_Placeholder_EBD_Magazine_2026.webp',
                'image_alt' => 'Placeholder fashion photograph.',
                'logo' => 'dark',
                'scrim' => 'dark',
                'scrim_strength' => 0.84,
                'panel' => false,
            ],
        ],
    ],
];

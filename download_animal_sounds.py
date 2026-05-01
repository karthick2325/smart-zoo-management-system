import yt_dlp
import os
import time

folder = "sounds"

# create sounds folder if not exists
if not os.path.exists(folder):
    os.makedirs(folder)

animals = [
"lion","tiger","elephant","giraffe","zebra","panda","rhino","bear","polar bear",
"hippopotamus","monkey","chimpanzee","gorilla","orangutan","deer","wolf","fox",
"jackal","hyena","leopard","cheetah","cougar","lynx","bobcat","wild boar","pig",
"goat","sheep","cow","buffalo","yak","kangaroo","koala","platypus","sloth",
"armadillo","anteater","meerkat","otter","beaver","mole","hedgehog","rabbit",
"hare","squirrel","chinchilla","bat",

"dolphin","whale","shark","orca","octopus","squid","jellyfish","crab","lobster",
"sea turtle","starfish","seahorse","manta ray","eel","piranha","salmon","tuna",
"clownfish","anglerfish","swordfish",

"peacock","parrot","eagle","owl","flamingo","penguin","swan","duck","goose",
"ostrich","emu","falcon","hawk","vulture","crow","sparrow","woodpecker",
"pigeon","kingfisher","heron",

"snake","anaconda","cobra","python","crocodile","alligator","iguana","gecko",
"chameleon","komodo dragon","monitor lizard","sea snake",

"frog","toad","salamander","newt","caecilian",

"butterfly","bee","ant","spider","scorpion","grasshopper","cricket",
"ladybug","mantis","cockroach"
]

for animal in animals:

    filename = animal.replace(" ", "_") + ".mp3"
    filepath = os.path.join(folder, filename)

    # skip already downloaded
    if os.path.exists(filepath):
        print("Already exists:", filename)
        continue

    search = f"ytsearch3:{animal} animal sound effect"

    ydl_opts = {
        'format': 'bestaudio/best',
        'outtmpl': filepath,
        'noplaylist': True,
        'postprocessors': [{
            'key': 'FFmpegExtractAudio',
            'preferredcodec': 'mp3',
        }],
        'quiet': True
    }

    try:
        with yt_dlp.YoutubeDL(ydl_opts) as ydl:
            ydl.download([search])

        print("Downloaded:", filename)

        # small delay to avoid YouTube blocking
        time.sleep(2)

    except Exception as e:
        print("Skipped:", animal)
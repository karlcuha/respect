# Задание «Глухая бабушка» для публикации на GitHub.
from random import randint

print("ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!")
podryad = 0

while True:
    fraza = input("> ").strip()

    if fraza.upper() == "ПОКА!":
        podryad += 1
    else:
        podryad = 0

    if podryad == 3:
        print("ДО СВИДАНИЯ, МИЛЫЙ!")
        break

    if fraza.endswith("!"):
        god = randint(1930, 1950)
        print(f"НЕТ, НИ РАЗУ С {god} ГОДА!")
    else:
        print("АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!")

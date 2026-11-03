import os
from pprint import pprint
import anthropic
from dotenv import load_dotenv
load_dotenv()
klient = anthropic.Anthropic(
    api_key=os.environ.get("ANTHROPIC_API_KEY")
)
MODEL = "claude-sonnet-5"

# --- Nástroje (obyčejné Python funkce) ---
def procenta(castka, procento):
    return castka * procento / 100

def cena_po_sleve(cena, sleva):
    return cena - cena * sleva / 100

funkce = {
    "procenta": procenta,
    "cena_po_sleve": cena_po_sleve,
}

TNastroje = [
    {
        "name": "procenta",
        "description": "Spočítá, kolik je zadané procento z částky.",
        "input_schema": {
            "type": "object",
            "properties": {
                "castka": {"type": "number", "description": "Základ, např. 2450"},
                "procento": {"type": "number", "description": "Procento, např. 17"},
            },
            "required": ["castka", "procento"],
        },
    },
    {
        "name": "cena_po_sleve",
        "description": "Spočítá konečnou cenu po odečtení slevy v procentech.",
        "input_schema": {
            "type": "object",
            "properties": {
                "cena": {"type": "number", "description": "Původní cena, např. 2450"},
                "sleva": {"type": "number", "description": "Sleva v procentech, např. 20"},
            },
            "required": ["cena", "sleva"],
        },
    },
]

dotaz = "Bunda stojí 2450 Kč a je ve slevě 28 %. Kolik ušetřím a kolik zaplatím?"
zpravy = [{"role": "user", "content": dotaz}]
print("Dotaz:", dotaz)

odpoved = klient.messages.create(
    model=MODEL,
    max_tokens=1024,
    tools=TNastroje,
    tool_choice={"type": "auto"},
    messages=zpravy
)
prvni_odpoved = odpoved

while odpoved.stop_reason == "tool_use":
    zpravy.append({"role": "assistant", "content": odpoved.content})

    vysledky = []
    for pozadavek in odpoved.content:
        if pozadavek.type != "tool_use":
            continue
        vysledek = funkce[pozadavek.name](**pozadavek.input)
        print(f"LLM volá nástroj {pozadavek.name}({pozadavek.input}) -> {vysledek}")
        vysledky.append(
            {
                "type": "tool_result",
                "tool_use_id": pozadavek.id,
                "content": str(vysledek),
            }
        )

    # Všechny výsledky posíláme zpět najednou v jedné zprávě
    zpravy.append({"role": "user", "content": vysledky})
    odpoved = klient.messages.create(
        model=MODEL,
        max_tokens=1024,
        tools=TNastroje,
        tool_choice={"type": "auto"},
        messages=zpravy
    )

print("Odpověď:", "".join(b.text for b in odpoved.content if b.type == "text"))
print("------")
print("--- Full response: ---")
pprint(odpoved)
print("------")
print("--- Response text: ---")
for blok in odpoved.content:
    if blok.type == "text":
        print(blok.text)
print("--- Response Tool call (z první odpovědi): ---")
for blok in prvni_odpoved.content:
    if blok.type == "tool_use":
        print(blok)

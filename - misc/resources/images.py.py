import os
import requests
from concurrent.futures import ThreadPoolExecutor
import time

UPLOAD_FOLDER = "assets/uploads"

MAX_WORKERS = 5 
session = requests.Session()

session.headers.update({
    'User-Agent': 'BiblioPediaStudentProject/1.0 (contact: student@example.com)'
})

BOOKS_DATA = {
    "Science_Tech": [
        ("Gray's Anatomy", "Henry Gray"), ("The Selfish Gene", "Richard Dawkins"),
        ("The Emperor of All Maladies", "Siddhartha Mukherjee"), ("Clean Code", "Robert C. Martin"),
        ("Brief Answers to the Big Questions", "Stephen Hawking"), ("The Immortal Life of Henrietta Lacks", "Rebecca Skloot"),
        ("Structure and Interpretation of Computer Programs", "Harold Abelson"), ("The C Programming Language", "Dennis Ritchie"),
        ("Silent Spring", "Rachel Carson"), ("Thinking, Fast and Slow", "Daniel Kahneman")
    ],
    "Fiction": [
        ("1984", "George Orwell"), ("To Kill a Mockingbird", "Harper Lee"),
        ("The Great Gatsby", "F. Scott Fitzgerald"), ("Pride and Prejudice", "Jane Austen"),
        ("One Hundred Years of Solitude", "Gabriel Garcia Marquez"), ("Beloved", "Toni Morrison"),
        ("The Catcher in the Rye", "J.D. Salinger"), ("Brave New World", "Aldous Huxley"),
        ("Frankenstein", "Mary Shelley"), ("Things Fall Apart", "Chinua Achebe")
    ],
    "History": [
        ("Sapiens", "Yuval Noah Harari"), ("The Guns of August", "Barbara Tuchman"),
        ("The Silk Roads", "Peter Frankopan"), ("Guns, Germs, and Steel", "Jared Diamond"),
        ("The Diary of a Young Girl", "Anne Frank"), ("A History of the World in 6 Glasses", "Tom Standage"),
        ("Bury My Heart at Wounded Knee", "Dee Brown"), ("Team of Rivals", "Doris Kearns Goodwin"),
        ("Prisoners of Geography", "Tim Marshall"), ("Postwar", "Tony Judt")
    ],
    "Social_Sciences": [
        ("Freakonomics", "Steven Levitt"), ("The Tipping Point", "Malcolm Gladwell"),
        ("Quiet", "Susan Cain"), ("The New Jim Crow", "Michelle Alexander"),
        ("Outliers", "Malcolm Gladwell"), ("Evicted", "Matthew Desmond"),
        ("The Better Angels of Our Nature", "Steven Pinker"), ("Factfulness", "Hans Rosling"),
        ("Nudge", "Richard Thaler"), ("Invisible Women", "Caroline Criado Perez")
    ],
    "Arts_Recreation": [
        ("Ways of Seeing", "John Berger"), ("The Story of Art", "E.H. Gombrich"),
        ("On Photography", "Susan Sontag"), ("Basketball and Other Things", "Shea Serrano"),
        ("The Architecture of Happiness", "Alain de Botton"), ("Kitchen Confidential", "Anthony Bourdain"),
        ("Chronicles", "Bob Dylan"), ("How Music Works", "David Byrne"),
        ("The War of Art", "Steven Pressfield"), ("Leonardo da Vinci", "Walter Isaacson")
    ],
    "Philosophy_Religion": [
        ("Meditations", "Marcus Aurelius"), ("The Republic", "Plato"),
        ("Man's Search for Meaning", "Viktor Frankl"), ("Thus Spoke Zarathustra", "Friedrich Nietzsche"),
        ("The Varieties of Religious Experience", "William James"), ("The Art of Happiness", "Dalai Lama"),
        ("Sophie's World", "Jostein Gaarder"), ("The God Delusion", "Richard Dawkins"),
        ("Zen and the Art of Motorcycle Maintenance", "Robert Pirsig"), ("Beyond Good and Evil", "Friedrich Nietzsche")
    ],
    "Practical_Lifestyle": [
        ("The Joy of Cooking", "Irma Rombauer"), ("Atomic Habits", "James Clear"),
        ("The Elements of Style", "William Strunk"), ("How to Win Friends and Influence People", "Dale Carnegie"),
        ("The Life-Changing Magic of Tidying Up", "Marie Kondo"), ("Getting Things Done", "David Allen"),
        ("The 4-Hour Chef", "Tim Ferriss"), ("Why We Sleep", "Matthew Walker"),
        ("Think and Grow Rich", "Napoleon Hill"), ("Salt Fat Acid Heat", "Samin Nosrat")
    ]
}

def download_file(url, filename):
    filepath = os.path.join(UPLOAD_FOLDER, filename)
    if os.path.exists(filepath): return
    try:
        r = session.get(url, stream=True, timeout=15)
        if r.status_code == 200:
            with open(filepath, 'wb') as f:
                for chunk in r.iter_content(chunk_size=8192):
                    f.write(chunk)
            print(f"✅ Saved: {filename}")
    except: pass

def process_book(item):
    category, title, author = item
    safe_title = title.replace(" ", "_").replace("'", "")
    safe_author = author.replace(" ", "_").replace("'", "")
    
    for attempt in range(3):
        try:
            query = f"https://openlibrary.org/search.json?title={title}&author={author}"
            res = session.get(query, timeout=10)
            
            if res.status_code == 200:
                data = res.json()
                if data.get('docs'):
                    doc = data['docs'][0]
                    if 'cover_i' in doc:
                        download_file(f"https://covers.openlibrary.org/b/id/{doc['cover_i']}-L.jpg", f"{category}_{safe_title}.jpg")
                    if 'author_key' in doc:
                        download_file(f"https://covers.openlibrary.org/a/olid/{doc['author_key'][0]}-L.jpg", f"{safe_author}.jpg")
                break 
            elif res.status_code == 429:
                time.sleep(2) 
        except:
            time.sleep(1)

if __name__ == "__main__":
    if not os.path.exists(UPLOAD_FOLDER): os.makedirs(UPLOAD_FOLDER)
    all_tasks = [(cat, t, a) for cat, books in BOOKS_DATA.items() for t, a in books]
    
    print(f"⚡ Starting Stable-Turbo Sync...")
    with ThreadPoolExecutor(max_workers=MAX_WORKERS) as executor:
        executor.map(process_book, all_tasks)
        
    print(f"\n✨ Sync Complete. Check your folder!")
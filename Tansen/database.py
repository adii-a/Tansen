import mysql.connector

# Database connection configuration
db_config = {
    "host": "localhost",
    "user": "root",              # change this if different
    "password": "root", # replace with your MySQL password
    "database": "tansen_library"
}

# New songs to insert
new_songs = [
    ("Desert Rose", "Sting", 1999, "World", "https://www.youtube.com/watch?v=C3lWwBslWqg"),
    ("Bohemian Rhapsody", "Queen", 1975, "Rock", "https://www.youtube.com/watch?v=fJ9rUzIMcZQ"),
    ("Shape of You", "Ed Sheeran", 2017, "Pop", "https://www.youtube.com/watch?v=JGwWNGJdvx8"),
    ("Mere Rashke Qamar", "Rahat Fateh Ali Khan", 2017, "Sufi", "https://www.youtube.com/watch?v=ubn3jQeAvzc"),
    ("Aadat", "Jal", 2003, "Pop Rock", "https://www.youtube.com/watch?v=Hpp7Fs72G10"),
    ("Tujh Mein Rab Dikhta Hai", "Roop Kumar Rathod", 2008, "Romantic", "https://www.youtube.com/watch?v=xVvJMg8af0Q"),
    ("Tum Hi Ho", "Arijit Singh", 2013, "Romantic", "https://www.youtube.com/watch?v=Umqb9KENgmk"),
    ("Hotel California", "Eagles", 1976, "Classic Rock", "https://www.youtube.com/watch?v=EqPtz5qN7HM"),
    ("Jai Ho", "A. R. Rahman", 2008, "Bollywood", "https://www.youtube.com/watch?v=Yc5OyXmHD0w"),
    ("Blinding Lights", "The Weeknd", 2019, "Synthpop", "https://www.youtube.com/watch?v=4NRXx6U8ABQ"),
]

try:
    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor()

    insert_query = """
        INSERT INTO songs (name, artist, year, genre, youtube)
        VALUES (%s, %s, %s, %s, %s)
    """

    cursor.executemany(insert_query, new_songs)
    conn.commit()
    print(f"{cursor.rowcount} new songs added to the database.")

except mysql.connector.Error as err:
    print(f"Error: {err}")
finally:
    if conn.is_connected():
        cursor.close()
        conn.close()

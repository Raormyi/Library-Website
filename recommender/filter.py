from pathlib import Path

from connector import *
from isbn import normalise_isbn

DATASET_DIR = Path(__file__).resolve().parent.parent / "Dataset"

ratings = pl.read_csv(DATASET_DIR / "Ratings.csv",
                schema_overrides={"isbn": pl.Utf8},
                truncate_ragged_lines=True)
# Books are matched by their 13-digit ISBN
available_books = available_books.with_columns(
    pl.Series('isbn13', [normalise_isbn(isbn) for isbn in available_books['isbn']], dtype=pl.Utf8))

all_ratings = pl.concat([ratings, my_ratings.cast(ratings.schema)], how="vertical")
all_ratings = all_ratings.with_columns(
    pl.Series('isbn13', [normalise_isbn(isbn) for isbn in all_ratings['isbn']], dtype=pl.Utf8))

# A rating of 0 in the dataset means that the user did not give a score, so it is not used
filtered_ratings = all_ratings.filter(
    pl.col('isbn13').is_in(available_books['isbn13'].to_list()) & (pl.col('rating') > 0))

# Books rated on the website, so that they are not recommended to the same user again
rated_books = {}
for user_id, isbn in my_ratings.select('user_id', 'isbn').iter_rows():
    rated_books.setdefault(user_id, set()).add(normalise_isbn(isbn))



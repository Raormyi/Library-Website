def normalise_isbn(isbn):
    """Convert an ISBN to its 13-digit form, so that the same book always has the same ISBN.

    The ratings dataset uses 10-digit ISBNs without their leading zeros, while most library
    books have 13-digit ones. Values that are not valid ISBNs are returned unchanged.
    """
    isbn = str(isbn).strip().upper().replace("-", "").replace(" ", "")
    isbn10 = isbn.zfill(10)

    if len(isbn10) != 10 or not isbn10[:9].isdigit() or not (isbn10[9].isdigit() or isbn10[9] == "X"):
        return isbn

    # The last character of a 10-digit ISBN is a check digit, where X stands for 10
    digits = [int(d) for d in isbn10[:9]] + [10 if isbn10[9] == "X" else int(isbn10[9])]
    if sum((10 - i) * d for i, d in enumerate(digits)) % 11 != 0:
        return isbn

    isbn12 = "978" + isbn10[:9]
    total = sum(int(d) * (3 if i % 2 else 1) for i, d in enumerate(isbn12))
    return isbn12 + str((10 - total % 10) % 10)

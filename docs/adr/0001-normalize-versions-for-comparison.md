# Normalize versions for comparison

Composer's comparator treats `1.2.3` and `1.2.3.0` as different versions.
ComSem normalizes both arguments before comparison so these forms compare equal.
Sorting and filtering preserve the original strings so scripts can use the results as exact tag names.

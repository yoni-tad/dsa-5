# Quicksort Algorithm

## 📌 What is Quicksort?

Quicksort is a sorting method that works by selecting a value called a pivot and dividing the list into two parts: numbers smaller than the pivot and numbers greater than the pivot. It then repeats this process on each part until the entire list is sorted. This approach is called divide and conquer because the problem is broken into smaller pieces and solved step by step.

---

## 📤 Example Output

Original Array: [38, 27, 43, 3, 9, 82, 10]

Pivot chosen: 38  
Left: [27, 3, 9, 10] | Right: [43, 82]

Pivot chosen: 27  
Left: [3, 9, 10] | Right: []

Pivot chosen: 3  
Left: [] | Right: [9, 10]

...

Final Sorted Array: [3, 9, 10, 27, 38, 43, 82]

---

## ⏱️ Time Complexity

Quicksort is usually very fast.

- Average case: O(n log n), which means it performs efficiently for most inputs.
- Worst case: O(n²), which happens when the splits are very unbalanced.

---

## ⚠️ Pivot Choice

The pivot plays an important role in performance.

- A good pivot splits the array into two equal parts, making the algorithm fast.
- A bad pivot creates uneven splits, which slows the algorithm down.

To improve performance, better pivot choices can be used, such as random selection or choosing a middle value.

---

## ⚖️ Quicksort vs Mergesort

- Quicksort uses less memory because it sorts in place.
- Mergesort requires extra memory to merge arrays.
- Quicksort is usually faster in real-world applications.
- Mergesort guarantees O(n log n) time even in the worst case.
- Mergesort is easier to run in parallel systems.

---

## ✍️ Explanation

Quicksort is often preferred in practice because it is very fast and efficient for most real-world data. Even though it has a worst-case time complexity of O(n²), it usually performs close to O(n log n). It also uses less memory since it sorts the data in place, making it a practical choice for many applications.

The choice of pivot greatly affects how well Quicksort performs. When the pivot divides the array into two balanced parts, the algorithm runs quickly. However, if the pivot creates uneven splits, the performance becomes slower. Using better strategies like random pivot selection helps maintain good performance.

Quicksort and Mergesort both follow the divide-and-conquer approach, but they differ in how they apply it. Quicksort divides the array based on a pivot and processes each part independently without merging. Mergesort, on the other hand, divides the array evenly and then merges the sorted parts back together. This makes Quicksort simpler but more sensitive to pivot choice.

---

## 🧾 Summary

Quicksort is a fast and memory-efficient sorting algorithm that works well in most situations. Its performance depends on choosing a good pivot, and although it can be slow in the worst case, it is still widely used because of its speed and simplicity. Compared to Mergesort, it uses less memory and is often faster in practice, making it a popular choice for sorting data.

## By Yonatan Tadese

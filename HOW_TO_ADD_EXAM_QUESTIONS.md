# How to Add Exam Questions from PDF

## 📋 Overview
Since I cannot directly access external PDFs, I've created a user-friendly system for you to manually add exam questions to your database.

## 🚀 Quick Start

### Step 1: Add the Exam Paper
1. Go to: `http://localhost/aditi-yoga/admin/exam-add.php`
2. Fill in the details:
   - **Title**: "UGC NET Yoga - 25 June 2025 Morning Shift Paper 1"
   - **Exam Type**: Select "UGC-NET"
   - **Year**: 2025
   - **Duration**: 180 minutes (or as per paper)
   - **Total Marks**: 100 (or as per paper)
   - **Mock Test**: Check this if students should be able to attempt online
3. **Upload PDF** (Optional):
   - Download the PDF from: https://humanperitus.in/wp-content/uploads/2025/09/25-June-2025-Morning-Shift-Paper-1-Question-Paper.pdf
   - Upload it as "Question Paper"
4. Click "Add Exam Paper"

### Step 2: Add Individual Questions
After adding the exam paper, you'll be redirected to add questions.

**For each question from the PDF:**

1. **Question Type**: Choose MCQ/True-False/Short Answer
2. **Question Text**: Copy the question from PDF
3. **Options** (for MCQ):
   - Option A: First choice
   - Option B: Second choice
   - Option C: Third choice
   - Option D: Fourth choice
4. **Correct Answer**: Enter A, B, C, or D
5. **Marks**: Usually 1 or 2 marks per question
6. **Explanation**: Add explanation (optional but helpful)
7. Click "Add Question & Continue"

Repeat for all questions in the PDF.

## 📝 Example Question Entry

### From PDF:
```
Q1. Which of the following is NOT a limb of Ashtanga Yoga?
A) Yama
B) Niyama
C) Karma
D) Dhyana

Answer: C
```

### How to Enter:
- **Question Type**: Multiple Choice (MCQ)
- **Question Text**: "Which of the following is NOT a limb of Ashtanga Yoga?"
- **Option A**: "Yama"
- **Option B**: "Niyama"
- **Option C**: "Karma"
- **Option D**: "Dhyana"
- **Correct Answer**: "C"
- **Marks**: 1
- **Explanation**: "Karma is not one of the eight limbs of Ashtanga Yoga. The eight limbs are: Yama, Niyama, Asana, Pranayama, Pratyahara, Dharana, Dhyana, and Samadhi."

## 🎯 Tips for Faster Entry

1. **Open PDF in one window, admin panel in another**
2. **Copy-paste questions** to save time
3. **Use keyboard shortcuts**: Tab to move between fields
4. **Add questions in batches** - you can take breaks
5. **Save frequently** - each question is saved individually

## 🔧 Alternative: Bulk Import (Advanced)

If you have many questions, you can:

1. **Create a CSV file** with columns:
   - question_text
   - question_type
   - option_a, option_b, option_c, option_d
   - correct_answer
   - explanation
   - marks

2. **Use bulk import tool** (I can create this if needed)

## ✅ After Adding Questions

Once all questions are added:

1. Click "Done Adding Questions"
2. Go to Exam Vault to verify
3. Students can now:
   - View the exam paper
   - Download the PDF (if uploaded)
   - Attempt the mock test (if enabled)
   - See their scores and explanations

## 📊 Access URLs

- **Add Exam Paper**: http://localhost/aditi-yoga/admin/exam-add.php
- **Exam Vault (Admin)**: http://localhost/aditi-yoga/admin/exam-vault.php
- **Exam Vault (User)**: http://localhost/aditi-yoga/exam-vault.php

## 💡 Need Help?

If you have hundreds of questions and want a faster method:
1. I can create a bulk CSV import tool
2. I can create a copy-paste interface for multiple questions at once
3. I can help you structure the data for easier entry

Let me know if you'd like any of these enhancements!

<?php

namespace Database\Seeders;

use App\Models\University_book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UniversityBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books =[
            ['name' => 'The Law of Contract in South Africa', 'author' => 'Dale Hutchison, Chris Pretorius, et al.', 'summary' => 'This book provides an in-depth understanding of South African contract law, including key principles, case law, and practical applications. It is widely used by law faculties across the country.'],
            ['name' => 'Principles of Business Management', 'author' => 'J. Nieuwenhuizen', 'summary' => 'A comprehensive introduction to South African business management principles, focusing on planning, organizing, leading, and controlling within organizations.'],
            ['name' => 'Economics for South African Students', 'author' => 'Philip Mohr', 'summary' => 'Tailored to the South African economic landscape, this book explains economic theory, markets, inflation, unemployment, and fiscal policy in a local context.'],
            ['name' => 'Engineering Mathematics', 'author' => 'K.A. Stroud', 'summary' => 'Covers core mathematics skills needed in engineering studies, including algebra, calculus, complex numbers, and differential equations.'],
            ['name' => 'Introduction to Computer Science Using Python: A Computational Problem-Solving Focus', 'author' => 'Charles Dierbach', 'summary' => 'Introduces CS concepts through Python, emphasizing problem-solving and programming fundamentals, commonly used in CS101 courses.'],
            ['name' => 'South African Family Practice Manual', 'author' => 'Bob Mash (Editor)', 'summary' => 'A practical guide for medical students and junior doctors, especially in rural settings. Covers clinical procedures, patient care, and community health.'],
            ['name' => 'Becoming a Teacher', 'author' => 'Josef de Beer, Elize du Plessis, et al.', 'summary' => 'Provides foundational knowledge and reflective practices for students entering the teaching profession in South Africa.'],
            ['name' => 'Psychology: An Exploration', 'author' => 'Saundra K. Ciccarelli, J.N. White', 'summary' => 'This book provides a comprehensive introduction to the study of psychology. It covers key concepts, theories, and research across various areas of psychology, including biological, developmental, cognitive, and social psychology, with examples relevant to both local and global contexts. The book is widely used in introductory psychology courses in South Africa.'],
        ];

        foreach ($books as $book) {
           University_book::create($book);
        }
    }
}

//TODO Instead of hard coding in the seeder we can use Facoties for this with Faker lib (Preinstall)
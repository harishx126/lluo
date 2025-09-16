<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            "Technology" => [
                "Web Development", "Mobile Development", "Cybersecurity & Ethical Hacking", "AI & Machine Learning", "Hardware & Gadgets", "Cloud Computing & DevOps", "Open Source Projects", "Linux & Unix", "Data Science & Big Data"
            ],
            "Design & Creativity" => [
                "Graphic Design", "UI / UX", "3D Modeling & Animation", "Digital Art & Illustration", "Photography & Editing", "Motion Graphics", "Typography", "Branding & Identity"
            ],
            "Academics & Learning" => [
                "STEM (Science, Technology, Engineering, Math)", "Humanities & Social Sciences", "Language Learning", "Career & Internships", "Exam Preparation", "Study Tips & Productivity", "Research & Publishing"
            ],
            "Business & Startups" => [
                "Entrepreneurship", "Marketing & Growth Hacking", "Product Management", "Freelancing & Consulting", "E-commerce & Dropshipping", "Investing & Finance", "Business Tools & Software"
            ],
            "Gaming" => [
                "PC Gaming", "Console Gaming", "Mobile Gaming", "Game Development", "Esports & Streaming", "Retro Games", "Mods & Custom Content"
            ],
            "Arts, Music & Culture" => [
                "Music Production", "Musical Instruments", "Singing & Vocal Training", "Literature & Writing", "Film & TV", "Anime & Manga", "Theatre & Performing Arts"
            ],
            "Lifestyle & Personal Growth" => [
                "Health & Fitness", "Nutrition & Diet", "Mental Health & Wellbeing", "Travel & Adventure", "Life Hacks & Minimalism", "Relationships & Advice", "Motivation & Self-Improvement"
            ],
            "DIY & Hobbies" => [
                "Woodworking", "Electronics & Arduino", "Home Automation & Smart Homes", "Gardening", "Cooking & Baking", "Cars & Motorcycles", "Collectibles & Memorabilia"
            ],
            "Community & Discussion" => [
                "Off-topic Chat", "Ask Me Anything (AMA)", "Memes & Humor", "Local Communities & Meetups", "News & Current Events", "Debates & Opinions"
            ],
        ];

        foreach ($data as $groupName => $categories) {
            $group = Category::create(['name' => $groupName, 'parent_id' => null]);
            foreach ($categories as $categoryName) {
                Category::create(['name' => $categoryName, 'parent_id' => $group->id]);
            }
        }
    }
}

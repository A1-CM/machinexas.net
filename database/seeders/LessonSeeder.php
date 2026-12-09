<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            ['slug' => 'start-with-a-simple-budget', 'topic' => 'Budgeting', 'title' => 'Start with a simple budget', 'summary' => 'A budget is a plan for how you want to use the money you expect to receive.', 'content' => "Begin with take-home income for the period you are planning. List regular bills, everyday costs, and any savings you want to set aside.\n\nCompare the plan with what you actually record. A budget is a tool you can adjust as your needs or income change, not a score of how well you did.", 'read_minutes' => 2],
            ['slug' => 'fixed-and-flexible-costs', 'topic' => 'Spending', 'title' => 'Fixed and flexible costs', 'summary' => 'Grouping expenses by how often they change can make planning easier.', 'content' => "Some costs are fairly steady from one period to the next, such as a regular bill. Other costs can change more often, such as food, transport, or activities.\n\nThis distinction is a planning aid. Your own categories can reflect the way your household spends.", 'read_minutes' => 2],
            ['slug' => 'needs-wants-and-priorities', 'topic' => 'Spending', 'title' => 'Needs, wants, and priorities', 'summary' => 'Use categories as a way to think through trade-offs, without judging yourself.', 'content' => "A needs-and-wants framework is one way to review spending. Real choices are personal: a cost that is flexible for one household may be essential for another.\n\nTry asking what matters most for this period, what can be planned ahead, and whether a category limit still fits your circumstances.", 'read_minutes' => 3],
            ['slug' => 'make-a-savings-goal', 'topic' => 'Saving', 'title' => 'Make a savings goal easier to follow', 'summary' => 'A clear target and time frame help turn a broad intention into a plan.', 'content' => "Choose a goal name and an amount that makes sense for you. If you have a target date, include it. Then decide what contribution you can record regularly.\n\nProgress summaries use the contributions you enter. They do not predict future income or guarantee that you will reach a target by a particular date.", 'read_minutes' => 2],
            ['slug' => 'plan-for-irregular-expenses', 'topic' => 'Planning', 'title' => 'Plan for irregular expenses', 'summary' => 'Some costs arrive less often than monthly bills but are still part of a yearly plan.', 'content' => "Annual renewals, seasonal costs, and occasional maintenance can be easy to overlook in a month-to-month view. List the costs you know about and the dates you expect them.\n\nYou can divide an estimated amount across the periods before it is due, then review the estimate when you know more.", 'read_minutes' => 3],
            ['slug' => 'what-a-budget-summary-means', 'topic' => 'Budgeting', 'title' => 'What a budget summary can tell you', 'summary' => 'A summary is a view of recorded information, not a recommendation about what to do.', 'content' => "A monthly summary can compare recorded income, expenses, and budget limits for the dates you select. The result depends on the records you have added and how you categorized them.\n\nIf something looks unexpected, check dates, amounts, and categories first. Machinexas does not connect to a bank to verify entries.", 'read_minutes' => 2],
        ];

        foreach ($lessons as $lesson) {
            Lesson::query()->updateOrCreate(['slug' => $lesson['slug']], [...$lesson, 'is_published' => true]);
        }
    }
}

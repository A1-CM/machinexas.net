<div>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->
</div>
<form class="inline-form record-form" method="POST" action="{{ route('entries.store') }}">@csrf
    <div class="field"><label for="entry-type">Record type</label><select id="entry-type" name="type" required><option value="expense" @selected(old('type', 'expense') === 'expense')>Expense</option><option value="income" @selected(old('type') === 'income')>Income</option><option value="savings" @selected(old('type') === 'savings')>Savings</option></select></div>
    <div class="field"><label for="entry-category">Category</label><select id="entry-category" name="category" data-previous-category="{{ old('category') }}" required><optgroup label="Income">@foreach ($incomeCategories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach</optgroup><optgroup label="Expenses">@foreach ($expenseCategories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach</optgroup><optgroup label="Savings"><option value="Savings" @selected(old('category') === 'Savings')>Savings</option></optgroup></select></div>
    <div class="field"><label for="entry-description">Description</label><input id="entry-description" name="description" maxlength="180" required value="{{ old('description') }}" placeholder="What was this for?"></div>
    <div class="field"><label for="entry-amount">Amount ({{ $user->currency }})</label><input id="entry-amount" name="amount" type="number" min="0.01" max="999999999.99" step="0.01" required value="{{ old('amount') }}"></div>
    <div class="field"><label for="entry-date">Date</label><input id="entry-date" name="occurred_on" type="date" max="{{ now()->toDateString() }}" value="{{ old('occurred_on', now()->toDateString()) }}" required></div>
    <button class="button small" type="submit">Add record</button>
</form>

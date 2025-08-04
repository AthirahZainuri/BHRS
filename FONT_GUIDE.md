# Font System Guide

This guide provides a comprehensive overview of the font system implemented across the application.

## Font Families

### Primary Fonts
- **Inter** - Modern, clean sans-serif for UI elements, body text, and navigation
- **Playfair Display** - Elegant serif for headings, titles, and display text
- **Figtree** - Alternative sans-serif for body text (fallback)

## Font Classes

### Base Typography Classes

#### Font Family Classes
- `.font-display` - Playfair Display (for headings and titles)
- `.font-body` - Inter/Figtree (for body text)
- `.font-ui` - Inter (for UI elements)

#### Text Style Classes
- `.text-heading` - Playfair Display, semibold, dark gray
- `.text-body` - Inter/Figtree, regular weight, medium gray
- `.text-ui` - Inter, medium weight, medium gray
- `.text-caption` - Inter, small size, light gray
- `.text-label` - Inter, small, uppercase, medium gray
- `.text-button` - Inter, medium weight, letter spacing
- `.text-nav` - Inter, medium weight, small size
- `.text-table` - Inter, small size, regular weight
- `.text-table-header` - Inter, extra small, semibold, uppercase
- `.text-status` - Inter, extra small, semibold, uppercase

### Page-Specific Classes

#### Titles and Headings
- `.page-title` - Main page titles (Playfair Display, 2xl, semibold)
- `.section-title` - Section headings (Playfair Display, xl, semibold)
- `.card-title` - Card titles (Playfair Display, lg, semibold)
- `.modal-title` - Modal titles (Playfair Display, xl, semibold)

#### Form Elements
- `.form-label` - Form field labels (Inter, small, medium weight)
- `.form-input` - Form input text (Inter, small, dark gray)

#### UI Elements
- `.button-text` - Button text (Inter, small, medium weight)
- `.nav-text` - Navigation text (Inter, small, medium weight)
- `.table-header` - Table column headers (Inter, extra small, semibold, uppercase)
- `.table-cell` - Table cell text (Inter, small, dark gray)
- `.alert-text` - Alert/notification text (Inter, small)
- `.badge-text` - Badge/label text (Inter, extra small, semibold, uppercase)

## Implementation Examples

### Page Headers
```html
<h1 class="page-title">Page Title</h1>
<h2 class="section-title">Section Heading</h2>
<h3 class="card-title">Card Title</h3>
```

### Navigation
```html
<nav class="text-nav">
    <a href="#" class="nav-text">Navigation Link</a>
</nav>
```

### Forms
```html
<form>
    <label class="form-label">Field Label</label>
    <input type="text" class="form-input" />
    <button class="button-text">Submit</button>
</form>
```

### Tables
```html
<table>
    <thead>
        <tr>
            <th class="table-header">Column Header</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-cell">Table Data</td>
        </tr>
    </tbody>
</table>
```

### Modals
```html
<div class="modal">
    <h2 class="modal-title">Modal Title</h2>
    <p class="text-body">Modal content</p>
</div>
```

### Status Badges
```html
<span class="badge-text bg-green-100 text-green-800">Active</span>
<span class="text-status bg-red-100 text-red-800">Inactive</span>
```

## Pages to Update

Apply these font classes to the following pages:

### 1. Dashboard (`resources/views/dashboard.blade.php`)
- Page title: `.page-title`
- Section headings: `.section-title`
- Card titles: `.card-title`
- Statistics text: `.text-body`
- Chart labels: `.text-caption`

### 2. Calendar (`resources/views/calendar.blade.php`)
- Page title: `.page-title`
- Event titles: `.card-title`
- Date headers: `.section-title`
- Event details: `.text-body`

### 3. Reservation (`resources/views/reservation.blade.php`)
- Page title: `.page-title`
- Form labels: `.form-label`
- Form inputs: `.form-input`
- Table headers: `.table-header`
- Table cells: `.table-cell`
- Buttons: `.button-text`

### 4. Package (`resources/views/package.blade.php`)
- Page title: `.page-title`
- Package titles: `.card-title`
- Form elements: `.form-label`, `.form-input`
- Table elements: `.table-header`, `.table-cell`

### 5. Customer (`resources/views/customer.blade.php`)
- Page title: `.page-title`
- Customer names: `.card-title`
- Form elements: `.form-label`, `.form-input`
- Table elements: `.table-header`, `.table-cell`

### 6. Invoice (`resources/views/invoice.blade.php`)
- Page title: `.page-title`
- Invoice numbers: `.card-title`
- Form elements: `.form-label`, `.form-input`
- Table elements: `.table-header`, `.table-cell`
- Amount text: `.text-body`

### 7. Profile (`resources/views/profile/edit.blade.php`)
- Page title: `.page-title`
- Form labels: `.form-label`
- Form inputs: `.form-input`
- Buttons: `.button-text`

### 8. Authentication Pages
- Login (`resources/views/auth/login.blade.php`)
- Register (`resources/views/auth/register.blade.php`)
- Forgot Password (`resources/views/auth/forgot-password.blade.php`)
- Reset Password (`resources/views/auth/reset-password.blade.php`)

## Quick Reference

| Element Type | Class Name | Font Family | Size | Weight |
|-------------|------------|-------------|------|--------|
| Page Title | `.page-title` | Playfair Display | 2xl | Semibold |
| Section Title | `.section-title` | Playfair Display | xl | Semibold |
| Card Title | `.card-title` | Playfair Display | lg | Semibold |
| Modal Title | `.modal-title` | Playfair Display | xl | Semibold |
| Form Label | `.form-label` | Inter | sm | Medium |
| Form Input | `.form-input` | Inter | sm | Regular |
| Button Text | `.button-text` | Inter | sm | Medium |
| Navigation | `.nav-text` | Inter | sm | Medium |
| Table Header | `.table-header` | Inter | xs | Semibold |
| Table Cell | `.table-cell` | Inter | sm | Regular |
| Caption | `.text-caption` | Inter | sm | Regular |
| Badge | `.badge-text` | Inter | xs | Semibold |

## CSS Variables

The font system uses these CSS custom properties:

```css
:root {
    --font-display: 'Playfair Display', serif;
    --font-body: 'Inter', 'Figtree', system-ui, sans-serif;
    --font-ui: 'Inter', system-ui, sans-serif;
}
```

## Best Practices

1. **Consistency**: Always use the appropriate font class for each element type
2. **Hierarchy**: Use `.page-title` for main titles, `.section-title` for sections, `.card-title` for cards
3. **Readability**: Use `.text-body` for long-form content, `.text-caption` for secondary information
4. **UI Elements**: Use `.button-text`, `.nav-text`, `.form-label` for interactive elements
5. **Tables**: Use `.table-header` for headers and `.table-cell` for data
6. **Status**: Use `.badge-text` or `.text-status` for status indicators

## Migration Checklist

- [ ] Update all page titles to use `.page-title`
- [ ] Update all section headings to use `.section-title`
- [ ] Update all card titles to use `.card-title`
- [ ] Update all form labels to use `.form-label`
- [ ] Update all form inputs to use `.form-input`
- [ ] Update all buttons to use `.button-text`
- [ ] Update all navigation elements to use `.nav-text`
- [ ] Update all table headers to use `.table-header`
- [ ] Update all table cells to use `.table-cell`
- [ ] Update all modal titles to use `.modal-title`
- [ ] Update all status badges to use `.badge-text`
- [ ] Update all captions to use `.text-caption` 
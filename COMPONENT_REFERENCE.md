# 🎨 BizzSmart Mobile App - Visual Component Reference

A quick visual reference guide for all components used in the mobile app.

---

## 📦 Component Library

### Headers & Navigation

#### Page Header (Color Coded by Page)
```
┌─────────────────────────────────┐
│  📊 Page Title            [icon] │  ← Gradient background
│  [Button] [Button] [Button]     │  ← Navigation elements
└─────────────────────────────────┘
```
**Colors**: 
- Dashboard: Blue (#2563eb → #1e40af)
- POS: Green (#10b981 → #059669)
- HR: Amber (#f59e0b → #d97706)
- Reports: Purple (#8b5cf6 → #7c3aed)

#### Bottom Navigation
```
┌─────────────────────────────────┐
│ 🏠 Home │ 💰 Sales │ 👥 Staff  │
│ 📊 More │ ⚙️ Settings           │
└─────────────────────────────────┘
```
**States**:
- Active: Blue text with light blue background
- Inactive: Gray text

---

### Data Display Components

#### Status Card (KPI)
```
┌─────────────────┐
│ $12,450         │
│ Total Revenue   │
│ ↑ 12% vs prev   │ ← Green for increase
└─────────────────┘
```
**Variants**:
- Default: Blue gradient
- Success: Green gradient
- Warning: Yellow gradient
- Danger: Red gradient

#### Simple Card
```
┌─────────────────┐
│ 💳              │ ← Large emoji/icon
│ New Sale        │ ← Title (small)
│ Quick           │ ← Value (large)
└─────────────────┘
```
**Styling**:
- White background
- Light shadow
- Hover: Deeper shadow + lift effect

#### List Item
```
┌─────────────────────────────────┐
│ [Avatar] Name          ✓ Status │
│          Details              › │
└─────────────────────────────────┘
```
**Components**:
- Avatar: 40px circular gradient
- Name: Bold, 14px
- Details: Gray, 12px
- Status: Badge or icon
- Action: Right arrow or button

#### Table Row
```
┌─────────────────────────────────┐
│ Product      │ 45 sold │ ████  │
│ Pizza        │         │ 100%  │
│ Burger       │ 38 sold │ ███░  │
│              │         │ 84%   │
└─────────────────────────────────┘
```
**Features**:
- Text + number + progress bar
- Hover background color
- Hover shadow and lift

---

### Input & Form Components

#### Search Input
```
┌─────────────────────────────────┐
│ [Search products...]      [🔍]  │
└─────────────────────────────────┘
```
**Focus State**:
- Border color: Theme color
- Shadow: 0 0 0 3px rgba(theme, 0.1)

#### Text Input
```
┌─────────────────────────────────┐
│ Email Address                   │
│ [user@example.com................] │
└─────────────────────────────────┘
```
**Styles**:
- 12px label
- 14px input text
- 1px border
- 8px padding
- 8px border-radius

#### Select Dropdown
```
┌─────────────────────────────────┐
│ Department                      │
│ [Sales ▼              ........] │
│  Sales                          │
│  Marketing                      │
│  HR                             │
│  Operations                     │
└─────────────────────────────────┘
```

#### Text Area
```
┌─────────────────────────────────┐
│ Comments                        │
│ ┌──────────────────────────────┐│
│ │                              ││
│ │                              ││
│ └──────────────────────────────┘│
└─────────────────────────────────┘
```

---

### Button Variants

#### Primary Button
```
┌──────────────────┐
│  💾 Save Changes │ ← White text
└──────────────────┘ ← Gradient background
```
**Hover**: Translate Y(-2px) + Shadow
**Active**: Scale(0.98)
**Colors**: Depends on page theme

#### Secondary Button
```
┌──────────────────┐
│     Cancel       │ ← Dark text
└──────────────────┘ ← Light background
```
**Hover**: Lighten background
**Active**: Scale(0.98)

#### Danger Button
```
┌──────────────────┐
│      Delete      │ ← Red text
└──────────────────┘ ← Light red background
```

#### Button Group
```
┌─────────────────────────────────┐
│ [Clear]         [Checkout →]    │
│  ← Secondary      ← Primary     │
└─────────────────────────────────┘
```
**Grid**: 2 columns with gap

#### Icon Button
```
┌────┐
│ 🔔 │ ← Large emoji
└────┘ ← Circular background
```
**Size**: 40px × 40px
**Hover**: Scale(1.1) + Background change

---

### Badge & Label Components

#### Status Badge
```
✓ Completed  ← Green background + dark text
◐ Pending    ← Yellow background + dark text
✕ Cancelled  ← Red background + dark text
● Active     ← Green dot + text
● Offline    ← Red dot + text
```

#### Role Badge
```
[Manager]  ← Blue background
[Staff]    ← Indigo background
```

#### Label / Tag
```
[Sales]  [Active]  [Premium]
```

---

### Modal & Overlay

#### Modal Dialog
```
╔═════════════════════════════╗
║ Edit Employee          [×]  ║
╠═════════════════════════════╣
║ Full Name                   ║
║ [John Doe.................] ║
║                             ║
║ Email                       ║
║ [john@company.com.........] ║
║                             ║
║ Position                    ║
║ [Manager ▼..............]  ║
╠═════════════════════════════╣
║  [Cancel]     [Save]        ║
╚═════════════════════════════╝
```

**Features**:
- Centered on screen
- Header with close button (✕)
- Dividers between sections
- Buttons at bottom
- Overlay background (dark with transparency)

---

### Chart Components

#### Line Chart
```
      /\
     /  \      /\    /\
    /    \    /  \  /  \
___/______\__/____\/____\___
```
**Colors**: Theme gradient
**Points**: Visible circles at data points

#### Bar Chart
```
███ ████ █████ ████ ████
```
**Colors**: Gradient or solid theme color
**Width**: Responsive to container

#### Doughnut Chart
```
     ◎◎◎◎
   ◎◎     ◎◎
  ◎        ◎  45% Cash
 ◎          ◎ 35% Card
 ◎          ◎ 20% Wallet
  ◎        ◎
   ◎◎     ◎◎
     ◎◎◎◎
```

#### Progress Bar
```
████████████░░░░░░░ 60%
```
**Height**: 6px
**Border-radius**: 3px
**Background**: Light gray
**Fill**: Theme gradient

---

### Notification & Alert

#### Alert Box
```
┌──────────────────────────┐
│ 📊 Important message     │ ← Icon + text
└──────────────────────────┘
```
**Colors**:
- Info: Blue background + border
- Warning: Yellow background + border
- Error: Red background + border
- Success: Green background + border

#### Toast Notification
```
              ┌──────────────────┐
              │ ✓ Item added!    │ ← Auto-dismiss
              └──────────────────┘ ← Float at bottom
```
**Behavior**:
- Slides up from bottom
- Auto-hides after 2.5 seconds
- Green background (success)
- Can be modified for other types

---

### Empty State

#### No Data Message
```
        🛒

    No items in cart

   [Add some products]
```

**Components**:
- Large icon (48px)
- Centered text
- Optional action button

---

## 🎨 Color Combinations

### Theme Color Sets

#### Dashboard (Blue)
```
Primary:    #2563eb
Gradient:   #2563eb → #1e40af
Hover:      #1d4ed8
```

#### POS (Green)
```
Primary:    #10b981
Gradient:   #10b981 → #059669
Hover:      #059669
```

#### HR (Amber)
```
Primary:    #f59e0b
Gradient:   #f59e0b → #d97706
Hover:      #d97706
```

#### Reports (Purple)
```
Primary:    #8b5cf6
Gradient:   #8b5cf6 → #7c3aed
Hover:      #7c3aed
```

### Semantic Colors
```
Success:    #10b981  (Green)
Warning:    #f59e0b  (Amber)
Error:      #ef4444  (Red)
Info:       #3b82f6  (Blue)
Online:     #10b981  (Green)
Offline:    #ef4444  (Red)
Active:     #10b981  (Green)
Inactive:   #999999  (Gray)
```

---

## 📐 Spacing & Sizing

### Element Dimensions
```
Avatar:          40px × 40px (regular)
                 56px × 56px (large)
                 32px × 32px (small)

Icon Button:     40px × 40px
                 24px icon

Button Height:   44px (standard)
                 40px (small)

Input Height:    44px
                 12px padding vertical

Card Border:     1px (subtle)
                 2px (selected state)

Border Radius:   6px (small buttons)
                 8px (inputs)
                 10px (buttons)
                 12px (cards)
                 16px (modal)
                 50% (circle)
```

### Gap & Padding
```
Container:       20px (standard)
                 16px (mobile)

Grid Gap:        12px (card grid)
                 8px (tight)
                 16px (comfortable)

List Spacing:    12px between items
                 16px content padding

Button Gap:      12px in groups
```

---

## 🎬 Animation Specifications

### Slide Up
```
Duration: 600ms
Easing: ease-out
Transform: translateY(20px) → translateY(0)
Opacity: 0 → 1
Delay: 0-400ms (staggered)
```

### Fade In
```
Duration: 600ms
Easing: ease-out
Opacity: 0 → 1
Delay: 100-300ms
```

### Slide Down
```
Duration: 600ms
Easing: ease-out
Transform: translateY(-20px) → translateY(0)
Opacity: 0 → 1
Delay: 0ms
```

### Hover Scale
```
Duration: 200ms
Easing: ease-out
Transform: scale(1) → scale(1.05)
Box-shadow: light → medium
```

### Click Scale
```
Duration: 100ms
Transform: scale(1) → scale(0.98)
```

---

## 📱 Responsive Behavior

### Mobile (375px - 440px)
- Grid: 2 columns
- Padding: 16px
- Font: 14px body
- Button: 44px height

### Tablet (441px - 768px)
- Grid: 2-3 columns
- Padding: 20px
- Font: 14px-16px body
- Button: 44px-48px height

### Desktop (769px+)
- Grid: 3-4 columns
- Padding: 24px
- Font: 16px body
- Button: 48px height

---

## 🎯 Accessibility Features

### Color Contrast
- Text on background: 7:1 (AAA)
- UI component on background: 4.5:1 (AA)

### Focus Indicators
```
Input:focus:
  Border color: theme
  Shadow: 0 0 0 3px rgba(theme, 0.1)

Button:focus:
  Outline: 2px solid theme
  Outline-offset: 2px
```

### Touch Targets
```
Minimum: 44px × 44px
Preferred: 48px × 48px
Icon buttons: 40px minimum
```

---

## 📚 Component Usage Examples

### Using a Card
```html
<div class="card">
    <div class="card-icon">💳</div>
    <div class="card-title">Title</div>
    <div class="card-value">Value</div>
</div>
```

### Using a Button
```html
<button class="btn btn-primary">Button Text</button>
<button class="btn btn-secondary">Button Text</button>
<button class="btn btn-danger">Delete</button>
```

### Using a Badge
```html
<span class="badge badge-success">Completed</span>
<span class="badge badge-warning">Pending</span>
```

### Using a List Item
```html
<div class="list-item">
    <div class="list-item-left">
        <div class="list-item-avatar">AB</div>
        <div class="list-item-content">
            <div class="list-item-name">Name</div>
            <div class="list-item-detail">Detail</div>
        </div>
    </div>
    <span class="badge">Label</span>
</div>
```

---

## 🖼️ Visual Hierarchy

### Font Sizes
```
Page Title:        28px Bold
Section Title:     18px Bold
Card Title:        14px Bold
Button Text:       14px Bold
Body Text:         14px Regular
Label Text:        12px Semibold
Small Text:        11px Regular
```

### Color Priority
```
Primary Action:    Brand color
Secondary Action:  Light background color
Tertiary Action:   Gray or outlined
Disabled Action:   Gray + opacity
```

### Spacing Priority
```
Important content:  More spacing around
Secondary content:  Standard spacing
Supporting info:    Reduced spacing
```

---

**This visual reference guide covers all components used in the BizzSmart mobile app!** 🎉

For implementation details, see [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md)

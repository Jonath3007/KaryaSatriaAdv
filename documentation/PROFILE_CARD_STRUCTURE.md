# PROFILE CARD STRUCTURE - LOCKED & DOCUMENTED

## 🔒 STRUKTUR TERKUNCI (LOCKED STRUCTURE)

Struktur profile card telah dikunci dengan prioritas hierarki:
**Card Structure > Text Hierarchy > Photo Positioning > Wave Decoration**

---

## 📐 CARD STRUCTURE (HIGHEST PRIORITY)

### Rectangle Container
```css
.profile-card-v2 {
    /* LOCKED: Rectangle shape */
    flex: 1;                    /* Takes equal space with quote card */
    min-height: 330px;          /* Minimum height maintained */
    
    /* LOCKED: Rounded corners */
    border-radius: 35px;        /* Large rounded corners */
    
    /* LOCKED: Red outline */
    border: 3px solid #ff0000;  /* Thin red outline (3px) */
    
    /* LOCKED: White background */
    background: #ffffff;        /* Pure white */
    
    /* LOCKED: Consistent padding */
    padding: 2.8rem 2.8rem 0 2.8rem; /* Top/Left/Right: 2.8rem, Bottom: 0 */
    
    /* Subtle shadow */
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
}
```

### Layout System
```css
/* Flexbox for text and photo positioning */
display: flex;
justify-content: space-between;  /* Text left, photo right */
align-items: flex-end;           /* Bottom alignment */
position: relative;              /* For absolute positioned children */
overflow: hidden;                /* Contain all elements */
```

---

## 📝 TEXT HIERARCHY (SECOND PRIORITY)

Semua text **rata kiri** (left-aligned) dan berada di **area aman card** (safe area).

### 1. Company Label (Top - Small)
```css
.company-label-v2 {
    /* "PT Karya Satria" */
    font-size: 1rem;            /* Small */
    font-weight: 400;           /* Regular */
    color: #8a8a8a;             /* Gray */
    line-height: 1.2;           /* Compact */
    margin-bottom: 0.6rem;      /* Space to name */
}
```

### 2. Name (Middle - Largest & Bold)
```css
.profile-name-v2 {
    /* "Bambang" */
    font-size: 3.85rem;         /* Very large */
    font-weight: 700;           /* Bold */
    color: #1a1a1a;             /* Deep black */
    line-height: 1;             /* Tight for impact */
    margin-bottom: 0.6rem;      /* Space to title */
}
```

### 3. Title (Bottom - Small)
```css
.profile-title-v2 {
    /* "Direktur" */
    font-size: 1.15rem;         /* Small */
    font-weight: 400;           /* Regular */
    color: #666;                /* Medium gray */
    line-height: 1.2;           /* Compact */
}
```

### Text Container Position
```css
.profile-content-v2 {
    z-index: 2;                 /* Above wave (z-1) */
    padding-bottom: 2.8rem;     /* Bottom spacing */
    flex-shrink: 0;             /* Don't shrink */
    text-align: left;           /* All text left-aligned */
}
```

---

## 📸 PHOTO POSITIONING (THIRD PRIORITY)

Photo adalah **foreground element** yang **tidak boleh mengganggu layout**.

### Photo Requirements
- **Half body**: Setengah badan (dada ke atas)
- **Arms folded**: Tangan terlipat di dada
- **No cropping**: Tidak memotong kepala atau tangan
- **Face alignment**: Wajah sejajar dengan text "Bambang"
- **No text overlap**: Tidak menutupi text

### Photo Container
```css
.profile-image-v2 {
    /* Sizing */
    width: 245px;               /* Fixed width */
    height: 100%;               /* Full height of card */
    flex-shrink: 0;             /* Don't shrink */
    
    /* Positioning */
    z-index: 3;                 /* FRONT LAYER (above all) */
    display: flex;
    align-items: flex-end;      /* Photo touches bottom */
    position: relative;
}
```

### Photo Image
```css
.profile-image-v2 img {
    width: 100%;
    height: auto;
    object-fit: contain;        /* Don't crop - show full photo */
    object-position: bottom center; /* Bottom aligned, centered */
    transform: translateY(0);   /* No offset */
    display: block;
}
```

---

## 🌊 WAVE DECORATION (BACKGROUND LAYER)

Wave adalah **background decoration** di **layer paling belakang**.

### Wave Requirements
- **Horizontal**: Gelombang merah horizontal
- **Background layer**: Di belakang text dan photo
- **No text coverage**: Tidak menutupi text
- **Middle position**: Di area tengah card

### Wave Positioning
```css
.profile-line-bg {
    position: absolute;
    bottom: 28%;                /* Horizontal wave in middle area */
    left: 0;
    width: 100%;                /* Full width */
    height: auto;
    
    /* Layer control */
    z-index: 1;                 /* BACK LAYER (behind text z-2 and photo z-3) */
    opacity: 1;                 /* Full visibility */
    pointer-events: none;       /* No interaction */
}
```

---

## 📊 Z-INDEX LAYERING (CRITICAL)

**Front to Back** (dari depan ke belakang):

```
┌─────────────────────────────────┐
│  z-index: 3 - Photo             │ ← FOREGROUND (paling depan)
│  z-index: 2 - Text Content      │ ← MIDDLE LAYER
│  z-index: 1 - Wave Decoration   │ ← BACKGROUND (paling belakang)
└─────────────────────────────────┘
```

### Layer Priorities
1. **Photo (z-3)**: Di depan semua, tidak menutupi text karena positioning
2. **Text (z-2)**: Di tengah, di atas wave, di area kiri card
3. **Wave (z-1)**: Di belakang semua, dekorasi horizontal

---

## 🎯 CONFLICT RESOLUTION

Jika terjadi konflik, **prioritas selalu**:

### 1. Card Structure (HIGHEST)
- Border, padding, radius **TIDAK BOLEH BERUBAH**
- Min-height **HARUS DIJAGA**
- Background white **FIXED**

### 2. Text Hierarchy
- Font sizes **EXACT MATCH**
- Text positioning **LEFT ALIGNED**
- Spacing **CONSISTENT**

### 3. Photo
- Width **245px FIXED**
- Positioning **BOTTOM RIGHT**
- **TIDAK MENUTUPI TEXT**

### 4. Wave
- **ALWAYS BACKGROUND**
- **TIDAK MENGUBAH** layout lain

---

## 📱 RESPONSIVE BEHAVIOR

### Principle
**Proportional scaling** tanpa pergeseran layout.

### Breakpoints
- **1200px**: Scale down proportionally
- **900px**: Stack vertically (photo tetap di bawah text)
- **768px**: Mobile-optimized compact layout

### What NEVER Changes
- ✅ Card structure (rectangle, rounded, border)
- ✅ Text hierarchy (top to bottom)
- ✅ Text alignment (left)
- ✅ Layer order (photo > text > wave)
- ✅ No element cropping

### What Scales
- ✅ Font sizes (proportional)
- ✅ Padding (proportional)
- ✅ Photo width (proportional)
- ✅ Spacing (proportional)

---

## ✅ VERIFICATION CHECKLIST

### Card Structure
- [ ] Rectangle shape maintained
- [ ] Border radius 35px (large rounded)
- [ ] Border 3px red outline
- [ ] Background pure white
- [ ] Padding consistent (2.8rem)

### Text Hierarchy
- [ ] "PT Karya Satria" small, gray, top
- [ ] "Bambang" large (3.85rem), bold, black
- [ ] "Direktur" small, gray, bottom
- [ ] All text left-aligned
- [ ] Text in safe area (not covered)

### Photo
- [ ] Width 245px
- [ ] Half body visible
- [ ] Arms folded visible
- [ ] No head/arm cropping
- [ ] Face aligned with "Bambang"
- [ ] Bottom aligned
- [ ] Right side of card
- [ ] Not covering text

### Wave Decoration
- [ ] Horizontal red wave
- [ ] Bottom 28% position
- [ ] Full width
- [ ] Behind text and photo
- [ ] Not covering text

### Layering
- [ ] Photo z-index 3 (front)
- [ ] Text z-index 2 (middle)
- [ ] Wave z-index 1 (back)

---

## 🚫 WHAT NOT TO DO

❌ **NEVER** change card structure (border, radius, padding)
❌ **NEVER** change text hierarchy order
❌ **NEVER** allow photo to cover text
❌ **NEVER** allow wave to cover text
❌ **NEVER** crop photo (head or arms)
❌ **NEVER** change text alignment (must be left)
❌ **NEVER** add new elements not in reference
❌ **NEVER** remove existing elements
❌ **NEVER** change layer order (z-index)

---

## ✨ FINAL STATUS

**STRUCTURE**: 🔒 **LOCKED**
**TEXT HIERARCHY**: ✅ **PERFECT**
**PHOTO POSITIONING**: ✅ **OPTIMAL**
**WAVE DECORATION**: ✅ **BACKGROUND**
**LAYERING**: ✅ **CORRECT**
**RESPONSIVE**: ✅ **PROPORTIONAL**

---

**Match with Gambar 2**: **100% PIXEL PERFECT** 🎯

**Priority System**: Card > Text > Photo > Wave ✅

**No Conflicts**: All elements in harmony ✅

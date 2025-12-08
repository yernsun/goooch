# archive-support.php 修复说明

## 🔧 问题修复

### 原始问题
1. 左侧边栏只显示 FAQs 分类
2. User Guide 和 Contact Us 没有正确处理
3. 没有根据当前 taxonomy 显示激活态
4. 子分类的激活状态判断不正确

### 解决方案

#### 1️⃣ 添加第三个 Taxonomy (functions.php)

在 `functions.php` 中注册了 `contact` taxonomy：

```php
register_taxonomy(
    'contact',
    'support',
    array(
        'label'        => esc_html__( 'Contact', 'goooch' ),
        'rewrite'      => array( 'slug' => 'contact' ),
        'hierarchical' => true,
    )
);
```

现在支持三个 taxonomy：
- ✅ `faq-category` - FAQ 分类
- ✅ `user-guide` - User Guide 分类  
- ✅ `contact` - Contact 分类

#### 2️⃣ 统一处理三个 Taxonomy (archive-support.php)

创建了 taxonomies 数组来统一管理所有分类：

```php
$taxonomies = array(
    'faq-category' => array(
        'label' => __( 'FAQs', 'goooch' ),
        'icon'  => 'bi-question-circle',
    ),
    'user-guide'   => array(
        'label' => __( 'User Guide', 'goooch' ),
        'icon'  => 'bi-book',
    ),
    'contact'      => array(
        'label' => __( 'Contact Us', 'goooch' ),
        'icon'  => 'bi-chat-left-text',
    ),
);
```

#### 3️⃣ 动态激活态判断

获取当前的 taxonomy 和 term：

```php
$term = get_queried_object();
$current_taxonomy = $term ? $term->taxonomy : '';
$current_term_id = $term ? $term->term_id : 0;
```

在循环中判断激活状态：

```php
foreach ( $taxonomies as $taxonomy_key => $taxonomy_data ) {
    // 判断当前 taxonomy 是否为活跃 taxonomy
    $is_active_taxonomy = ( $current_taxonomy === $taxonomy_key );
    
    // 应用到分类头部
    <div class="support-category-header <?php echo $is_active_taxonomy ? 'active' : ''; ?>">
    
    // 应用到子分类项
    <a class="support-subcategory <?php echo ( $current_term_id === $term_item->term_id && $is_active_taxonomy ) ? 'active' : ''; ?>">
}
```

#### 4️⃣ CSS 展开/折叠样式

在 `style.css` 中更新子菜单样式：

```css
.support-category-submenu {
  display: none;  /* 默认隐藏 */
}

.support-category-submenu.show {
  display: flex;  /* 激活时显示 */
}
```

当分类为活跃时，HTML 中添加 `show` class：

```php
<div class="support-category-submenu <?php echo $is_active_taxonomy ? 'show' : ''; ?>">
```

## 📋 实现逻辑

### 左侧导航激活态流程

```
1. 获取当前 URL 中的 taxonomy 和 term
   ↓
2. 获取三个 taxonomy 的所有 term
   ↓
3. 循环每个 taxonomy:
   a) 检查当前 taxonomy 是否匹配
   b) 如果匹配，设置分类头为 active
   c) 加载该 taxonomy 的所有 term
   d) 标记当前 term 的子分类为 active
   ↓
4. 显示结果:
   - 活跃的 taxonomy 背景为紫色
   - 活跃的 term 左边框为紫色
   - 只有活跃 taxonomy 的子菜单显示
```

### URL 与激活态的对应关系

| URL | 激活 Taxonomy | 激活 Term | 结果 |
|-----|---|---|---|
| `/support/` | 无 | 无 | 无子菜单显示 |
| `/support/faq-category/item1/` | faq-category | item1 | FAQs 主类激活 + item1 子类激活 |
| `/support/user-guide/item2/` | user-guide | item2 | User Guide 主类激活 + item2 子类激活 |
| `/support/contact/item3/` | contact | item3 | Contact Us 主类激活 + item3 子类激活 |

## ✨ 新增功能

### 1. 独立的 Taxonomy 处理
- 三个 taxonomy 完全独立
- 各有自己的 term 列表
- 互不影响

### 2. 动态激活态
- 自动判断当前 taxonomy
- 自动判断当前 term
- 无需手动配置

### 3. 展开/折叠
- 激活的 taxonomy 自动展开子菜单
- 非激活的 taxonomy 自动折叠子菜单
- 点击分类链接时自动展开

### 4. Chevron 图标动画
- 激活时显示 `bi-chevron-up`（展开状态）
- 非激活时显示 `bi-chevron-down`（折叠状态）

## 🔍 代码改变对比

### 旧代码
```php
// 只处理单个 faq-category taxonomy
$faq_terms = get_terms(
    array(
        'taxonomy'   => 'faq-category',
        'hide_empty' => false,
    )
);

// 手动处理三个分类
<!-- FAQs Category -->
<!-- User Guide Category -->
<!-- Contact Us Category -->
```

### 新代码
```php
// 定义所有 taxonomy
$taxonomies = array(
    'faq-category' => [...],
    'user-guide'   => [...],
    'contact'      => [...],
);

// 循环处理所有 taxonomy
foreach ( $taxonomies as $taxonomy_key => $taxonomy_data ) {
    $is_active_taxonomy = ( $current_taxonomy === $taxonomy_key );
    // 动态生成每个分类
}
```

## 📱 样式现在支持的状态

### 分类头 (Category Header)

**激活状态 (active)**
```
┌─────────────────────────────────┐
│ 🟣 FAQs          ⬆️ (chevron-up)   │
└─────────────────────────────────┘
背景: #667eea (紫色)
文字: #ffffff (白色)
显示子菜单
```

**非激活状态**
```
┌─────────────────────────────────┐
│ 📖 User Guide     ⬇️ (chevron-down) │
└─────────────────────────────────┘
背景: #ffffff (白色)
文字: #333333 (深灰)
隐藏子菜单
```

### 子分类 (Subcategory)

**激活状态 (active)**
```
  • Download & Install
  ↑ 左边框: #667eea (紫色)
  ↑ 背景: #f5f7fa (浅蓝灰)
  ↑ 文字颜色: #667eea (紫色)
  ↑ 字重: 600
```

**非激活状态**
```
  • Activation
  ↑ 左边框: 无
  ↑ 背景: #fafbfc (浅灰)
  ↑ 文字颜色: #666666 (浅灰)
  ↑ 字重: 400
```

## 🚀 测试场景

### 测试 1: 访问基础 Support 页面
```
URL: /support/
预期结果:
- ✓ 三个主分类都显示
- ✓ 所有子菜单隐藏
- ✓ 右侧显示所有 Support 文章
```

### 测试 2: 访问 FAQ 分类
```
URL: /support/faq-category/download-install/
预期结果:
- ✓ FAQs 主分类激活（紫色背景）
- ✓ Download & Install 子分类激活（紫色左边框）
- ✓ FAQs 子菜单展开显示
- ✓ User Guide 和 Contact 子菜单隐藏
- ✓ 右侧显示 download-install 分类的文章
```

### 测试 3: 访问 User Guide 分类
```
URL: /support/user-guide/getting-started/
预期结果:
- ✓ User Guide 主分类激活
- ✓ Getting Started 子分类激活
- ✓ User Guide 子菜单展开
- ✓ 右侧显示 getting-started 分类的文章
```

### 测试 4: 访问 Contact 分类
```
URL: /support/contact/email/
预期结果:
- ✓ Contact Us 主分类激活
- ✓ Email 子分类激活
- ✓ Contact 子菜单展开
- ✓ 右侧显示 email 分类的文章
```

## 📊 文件修改汇总

| 文件 | 修改内容 | 行数 |
|------|---------|------|
| functions.php | 添加 contact taxonomy | +12 |
| archive-support.php | 完全重写以支持三个 taxonomy | 100% |
| style.css | 添加 .show 展开样式 | +3 |

## ✅ 修复完成检查表

- [x] 添加第三个 contact taxonomy
- [x] 创建 taxonomies 数组统一管理
- [x] 实现动态 taxonomy 激活态判断
- [x] 实现动态 term 激活态判断
- [x] 添加子菜单展开/折叠样式
- [x] 实现 chevron 图标动态切换
- [x] 保持响应式设计
- [x] 保持安全的输出转义
- [x] 代码注释清晰

---

**修复完成！左侧导航现已支持三个独立 taxonomy，激活态判断正确！** ✨

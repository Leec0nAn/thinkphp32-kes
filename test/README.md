# ThinkPHP 3.2.5 金仓测试

## 准备环境

准备 MySQL、Oracle、SQL Server 三种兼容模式的金仓专用测试库。测试账号需具备创建、读写和清理测试对象的权限。

配置 PHP 软件源后安装 PHP 5.6 NTS 和所需扩展（以 Ubuntu 为例）：

```bash
sudo apt update
sudo apt install php5.6-cli php5.6-xml php5.6-mbstring coreutils curl unzip
```

在仓库根目录创建 `kingbase-driver/`，将 `KingbaseES_V9_X64_Linux_PHP_NTS_5.6.tar` 中的 `pdo_kdb.so` 和 `libkci.so.5` 放入该目录。

## 配置测试工程

在 `test/` 目录打开终端，执行下列命令安装测试工程依赖、下载 PHPUnit：

```bash
curl -fL https://getcomposer.org/download/2.2.31/composer.phar \
  -o runtime/installed/composer/composer-2.2.phar

runners/php56 runtime/installed/composer/composer-2.2.phar install

curl -fL https://phar.phpunit.de/phpunit-5.7.27.phar \
  -o runtime/installed/phpunit/phpunit-5.7.27.phar
```

测试工程直接加载本仓库 `ThinkPHP/` 中的框架及金仓适配代码。

编辑 `config/local.jsonc`，填写 `kingbase_mysql`、`kingbase_oracle` 和 `kingbase_sqlserver` 的数据库连接信息。

## 运行测试

在 VS Code 中打开 `test/`，选择「终端 → 运行任务」，执行「金仓测试：运行全部交付用例」或「金仓测试：运行指定测试类」。指定测试类时，选择兼容模式并输入测试类名。

测试结果保存在 `results/`。用例与测试类的对应关系见 [PLAN-INDEX.md](PLAN-INDEX.md)。

也可在 `test/` 目录运行：

```bash
# 运行全部交付用例
runners/php56 runtime/installed/composer/composer-2.2.phar test

# 运行指定测试类
runners/php56 runners/run_phpunit.php --run --delivery \
  --framework thinkphp3.2.5 --mode mysql --class ConnectionLifecycleTest
```
